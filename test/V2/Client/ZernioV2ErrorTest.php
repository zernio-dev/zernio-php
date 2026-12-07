<?php

namespace Zernio\Test\V2\Client;

use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Zernio\V2\Api\AccountsApi;
use Zernio\V2\ApiException;
use Zernio\V2\Client\ZernioV2Error;

final class ZernioV2ErrorTest extends TestCase
{
    private const ENVELOPE = '{"error":{"code":"unknown_parameter","type":"invalid_request_error","message":"Unknown query parameter bogus","param":"bogus","issues":[{"path":"bogus","code":"unrecognized_keys","message":"Unrecognized key"}],"accepted":["limit","cursor"],"details":{"field":"bogus"},"requestId":"req_body","retryable":false,"docUrl":"https://docs.zernio.com/errors#unknown_parameter"}}';

    public function testEnvelopeOnAGeneratedCallBecomesZernioV2Error(): void
    {
        $mocked = new MockedClient([new Response(400, ['x-request-id' => 'req_header'], self::ENVELOPE)]);
        try {
            $mocked->client->api(AccountsApi::class)->listAccounts();
            $this->fail('expected ZernioV2Error');
        } catch (ZernioV2Error $error) {
            $this->assertSame(400, $error->status);
            $this->assertSame(400, $error->getCode());
            $this->assertSame('unknown_parameter', $error->errorCode);
            $this->assertSame('invalid_request_error', $error->type);
            $this->assertSame('Unknown query parameter bogus', $error->getMessage());
            $this->assertSame('bogus', $error->param);
            $this->assertSame('unrecognized_keys', $error->issues[0]['code']);
            $this->assertSame(['limit', 'cursor'], $error->accepted);
            $this->assertSame(['field' => 'bogus'], $error->details);
            $this->assertSame('req_body', $error->requestId);
            $this->assertFalse($error->retryable);
            $this->assertSame('https://docs.zernio.com/errors#unknown_parameter', $error->docUrl);
        }
    }

    public function testRetryableFlagAndHeaderRequestId(): void
    {
        $body = '{"error":{"code":"rate_limited","type":"rate_limit_error","message":"Slow down","retryable":true,"details":{"scope":"minute","retryAfterSeconds":3}}}';
        $mocked = new MockedClient([new Response(429, ['X-Request-Id' => 'req_header'], $body)]);
        try {
            $mocked->client->httpClient()->request('GET', 'https://api.zernio.com/v2/accounts');
            $this->fail('expected ZernioV2Error');
        } catch (ZernioV2Error $error) {
            $this->assertSame(429, $error->status);
            $this->assertSame('rate_limited', $error->errorCode);
            $this->assertTrue($error->retryable);
            $this->assertSame('req_header', $error->requestId);
            $this->assertSame(3, $error->details['retryAfterSeconds']);
        }
    }

    public function testBodyWithoutEnvelopeFallsBackToHttpStatus(): void
    {
        $mocked = new MockedClient([new Response(502, ['x-request-id' => 'req_gw'], '<html>Bad gateway</html>')]);
        try {
            $mocked->client->api(AccountsApi::class)->listAccounts();
            $this->fail('expected ZernioV2Error');
        } catch (ZernioV2Error $error) {
            $this->assertSame(502, $error->status);
            $this->assertSame('http_502', $error->errorCode);
            $this->assertSame('api_error', $error->type);
            $this->assertSame('HTTP 502 Bad Gateway', $error->getMessage());
            $this->assertSame('req_gw', $error->requestId);
            $this->assertFalse($error->retryable);
        }
    }

    public function testConnectionFailureBecomesNetworkError(): void
    {
        $request = new Request('GET', 'https://api.zernio.com/v2/accounts');
        $mocked = new MockedClient([new ConnectException('Could not resolve host', $request)]);
        try {
            $mocked->client->api(AccountsApi::class)->listAccounts();
            $this->fail('expected ZernioV2Error');
        } catch (ZernioV2Error $error) {
            $this->assertSame(0, $error->status);
            $this->assertSame('network_error', $error->errorCode);
            $this->assertSame('connection_error', $error->type);
            $this->assertInstanceOf(ConnectException::class, $error->getPrevious());
        }
    }

    public function testTimeoutBecomesTimeoutError(): void
    {
        $request = new Request('GET', 'https://api.zernio.com/v2/accounts');
        $mocked = new MockedClient([new ConnectException('Operation timed out', $request, null, ['errno' => 28])]);
        try {
            $mocked->client->api(AccountsApi::class)->listAccounts();
            $this->fail('expected ZernioV2Error');
        } catch (ZernioV2Error $error) {
            $this->assertSame('timeout', $error->errorCode);
        }
    }

    public function testTransportFailureWithoutResponseBecomesNetworkError(): void
    {
        $request = new Request('GET', 'https://api.zernio.com/v2/accounts');
        $mocked = new MockedClient([new RequestException('cURL error 56: Recv failure: Connection reset by peer', $request)]);
        try {
            $mocked->client->api(AccountsApi::class)->listAccounts();
            $this->fail('expected ZernioV2Error');
        } catch (ZernioV2Error $error) {
            $this->assertSame(0, $error->status);
            $this->assertSame('network_error', $error->errorCode);
            $this->assertSame('connection_error', $error->type);
            $this->assertInstanceOf(RequestException::class, $error->getPrevious());
        }
    }

    public function testRedirectIsFollowedInsteadOfConverted(): void
    {
        $mocked = new MockedClient([
            new Response(307, ['Location' => 'https://api.zernio.com/v2/accounts?limit=2']),
            new Response(200, [], '{"data":[],"pagination":{"nextCursor":null,"hasMore":false}}'),
        ]);
        $page = $mocked->client->api(AccountsApi::class)->listAccounts(limit: 2);
        $this->assertSame([], $page->getData());
        $this->assertCount(2, $mocked->sent);
    }

    public function testConverterFromTheGeneratedApiException(): void
    {
        $exception = new ApiException('[404] Not found', 404, ['X-Request-Id' => ['req_404']], '{"error":{"code":"not_found","type":"invalid_request_error","message":"No such account"}}');
        $error = ZernioV2Error::fromApiException($exception);
        $this->assertSame(404, $error->status);
        $this->assertSame('not_found', $error->errorCode);
        $this->assertSame('No such account', $error->getMessage());
        $this->assertSame('req_404', $error->requestId);
        $this->assertSame($exception, $error->getPrevious());
    }
}
