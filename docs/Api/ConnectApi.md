# Zernio\ConnectApi

OAuth and credential flows for connecting accounts, plus per-platform selection steps (Facebook pages, Pinterest boards, LinkedIn organizations, Google Business Profile locations, etc.).

All URIs are relative to https://zernio.com/api, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**addOrgConnectionMailbox()**](ConnectApi.md#addOrgConnectionMailbox) | **POST** /v1/org-connections/{orgConnectionId}/mailboxes | Add a mailbox from an organization connection |
| [**assignGoogleBusinessLocation()**](ConnectApi.md#assignGoogleBusinessLocation) | **POST** /v1/accounts/{accountId}/gmb-locations/assign | Assign Google Business Profile location to another profile |
| [**completeMetaAdsBusinessLogin()**](ConnectApi.md#completeMetaAdsBusinessLogin) | **GET** /v1/connect/meta-ads/callback | Complete Meta business login |
| [**completeTelegramConnect()**](ConnectApi.md#completeTelegramConnect) | **PATCH** /v1/connect/telegram | Check Telegram status |
| [**completeWhatsAppPhoneSelection()**](ConnectApi.md#completeWhatsAppPhoneSelection) | **POST** /v1/connect/whatsapp/select-phone-number | Complete number selection |
| [**configureTikTokAdsBrandIdentity()**](ConnectApi.md#configureTikTokAdsBrandIdentity) | **PATCH** /v1/connect/tiktok-ads | Set TikTok brand identity |
| [**connectAdRollAdsCredentials()**](ConnectApi.md#connectAdRollAdsCredentials) | **POST** /v1/connect/adroll-ads/credentials | Connect AdRoll conversions |
| [**connectAds()**](ConnectApi.md#connectAds) | **GET** /v1/connect/{platform}/ads | Connect ads for a platform |
| [**connectAppLovinAdsCredentials()**](ConnectApi.md#connectAppLovinAdsCredentials) | **POST** /v1/connect/applovin-ads/credentials | Connect an AppLovin account (not available yet) |
| [**connectAttentiveCredentials()**](ConnectApi.md#connectAttentiveCredentials) | **POST** /v1/connect/attentive/credentials | Connect an Attentive company |
| [**connectAwinCredentials()**](ConnectApi.md#connectAwinCredentials) | **POST** /v1/connect/awin/credentials | Connect an Awin advertiser |
| [**connectBlueskyCredentials()**](ConnectApi.md#connectBlueskyCredentials) | **POST** /v1/connect/bluesky/credentials | Connect Bluesky account |
| [**connectChargebeeCredentials()**](ConnectApi.md#connectChargebeeCredentials) | **POST** /v1/connect/chargebee/credentials | Connect a Chargebee site |
| [**connectCriteoAdsCredentials()**](ConnectApi.md#connectCriteoAdsCredentials) | **POST** /v1/connect/criteo-ads/credentials | Connect a Criteo partner |
| [**connectCustomEndpointCredentials()**](ConnectApi.md#connectCustomEndpointCredentials) | **POST** /v1/connect/custom-endpoint/credentials | Connect a custom endpoint |
| [**connectDiscordChannel()**](ConnectApi.md#connectDiscordChannel) | **POST** /v1/connect/discord | Connect a Discord channel |
| [**connectImpactCredentials()**](ConnectApi.md#connectImpactCredentials) | **POST** /v1/connect/impact/credentials | Connect an Impact program |
| [**connectKlaviyoCredentials()**](ConnectApi.md#connectKlaviyoCredentials) | **POST** /v1/connect/klaviyo/credentials | Connect a Klaviyo account |
| [**connectLineCredentials()**](ConnectApi.md#connectLineCredentials) | **POST** /v1/connect/line/credentials | Connect LINE Official Account |
| [**connectMailchimpCredentials()**](ConnectApi.md#connectMailchimpCredentials) | **POST** /v1/connect/mailchimp/credentials | Connect a Mailchimp account |
| [**connectNextdoorAdsCredentials()**](ConnectApi.md#connectNextdoorAdsCredentials) | **POST** /v1/connect/nextdoor-ads/credentials | Connect Nextdoor Ads conversions |
| [**connectOpenAIAdsCredentials()**](ConnectApi.md#connectOpenAIAdsCredentials) | **POST** /v1/connect/openai-ads/credentials | Connect an OpenAI Ads account |
| [**connectOutbrainAdsCredentials()**](ConnectApi.md#connectOutbrainAdsCredentials) | **POST** /v1/connect/outbrain-ads/credentials | Connect an Outbrain marketer |
| [**connectPaddleCredentials()**](ConnectApi.md#connectPaddleCredentials) | **POST** /v1/connect/paddle/credentials | Connect a Paddle account |
| [**connectQuoraAdsCredentials()**](ConnectApi.md#connectQuoraAdsCredentials) | **POST** /v1/connect/quora-ads/credentials | Connect Quora Ads conversions |
| [**connectShopifyWithToken()**](ConnectApi.md#connectShopifyWithToken) | **POST** /v1/connect/shopify/token | Connect a Shopify store with a custom-app Admin token |
| [**connectSlackChannel()**](ConnectApi.md#connectSlackChannel) | **POST** /v1/connect/slack | Connect a Slack channel |
| [**connectSnapchatAdsCredentials()**](ConnectApi.md#connectSnapchatAdsCredentials) | **POST** /v1/connect/snapchat-ads/credentials | Connect a Snapchat Ads pixel |
| [**connectSpotifyAdsCredentials()**](ConnectApi.md#connectSpotifyAdsCredentials) | **POST** /v1/connect/spotify-ads/credentials | Connect Spotify Ads conversions |
| [**connectTaboolaAdsCredentials()**](ConnectApi.md#connectTaboolaAdsCredentials) | **POST** /v1/connect/taboola-ads/credentials | Connect a Taboola account |
| [**connectTradeDeskAdsCredentials()**](ConnectApi.md#connectTradeDeskAdsCredentials) | **POST** /v1/connect/tradedesk-ads/credentials | Connect a Trade Desk tracking tag |
| [**connectTradeDeskAdsPartner()**](ConnectApi.md#connectTradeDeskAdsPartner) | **POST** /v1/connect/tradedesk-ads/partner | Connect a Trade Desk partner for ads management |
| [**connectWebflowWithSiteToken()**](ConnectApi.md#connectWebflowWithSiteToken) | **POST** /v1/connect/webflow/token | Connect Webflow with a site API token |
| [**connectWechatCredentials()**](ConnectApi.md#connectWechatCredentials) | **POST** /v1/connect/wechat/credentials | Connect WeChat Official Account |
| [**connectWhatsAppCredentials()**](ConnectApi.md#connectWhatsAppCredentials) | **POST** /v1/connect/whatsapp/credentials | Connect WhatsApp via credentials |
| [**connectWhatsAppEmbeddedSignup()**](ConnectApi.md#connectWhatsAppEmbeddedSignup) | **POST** /v1/connect/whatsapp/embedded-signup | Connect WhatsApp from Embedded Signup |
| [**connectWhopAdsCredentials()**](ConnectApi.md#connectWhopAdsCredentials) | **POST** /v1/connect/whop-ads/credentials | Connect a Whop account |
| [**connectWordPressWithApplicationPassword()**](ConnectApi.md#connectWordPressWithApplicationPassword) | **POST** /v1/connect/wordpress/token | Connect self-hosted WordPress with an application password |
| [**createConnectCustomDomain()**](ConnectApi.md#createConnectCustomDomain) | **POST** /v1/connect/custom-domains | Add a custom domain |
| [**createGoogleBusinessLocation()**](ConnectApi.md#createGoogleBusinessLocation) | **POST** /v1/accounts/{accountId}/gmb-locations | Create Google Business Profile location |
| [**createGoogleOrgConnection()**](ConnectApi.md#createGoogleOrgConnection) | **POST** /v1/connect/google/org | Start a Google Workspace organization connection |
| [**createMicrosoftOrgConnection()**](ConnectApi.md#createMicrosoftOrgConnection) | **POST** /v1/connect/microsoft/org | Start a Microsoft 365 organization connection |
| [**createOAuthApp()**](ConnectApi.md#createOAuthApp) | **POST** /v1/connect/oauth-apps | Add an OAuth app |
| [**createPinterestBoard()**](ConnectApi.md#createPinterestBoard) | **POST** /v1/accounts/{accountId}/pinterest-boards | Create Pinterest board |
| [**createPlatformInvite()**](ConnectApi.md#createPlatformInvite) | **POST** /v1/platform-invites | Create a connect link |
| [**createYoutubePlaylist()**](ConnectApi.md#createYoutubePlaylist) | **POST** /v1/accounts/{accountId}/youtube-playlists | Create YouTube playlist |
| [**deleteConnectCustomDomain()**](ConnectApi.md#deleteConnectCustomDomain) | **DELETE** /v1/connect/custom-domains/{domainId} | Remove a custom domain |
| [**deleteOAuthApp()**](ConnectApi.md#deleteOAuthApp) | **DELETE** /v1/connect/oauth-apps/{appId} | Remove an OAuth app |
| [**deleteOrgConnection()**](ConnectApi.md#deleteOrgConnection) | **DELETE** /v1/org-connections/{orgConnectionId} | Delete an organization connection |
| [**getAmazonAdsConnectUrl()**](ConnectApi.md#getAmazonAdsConnectUrl) | **GET** /v1/connect/amazonads | Get Amazon Ads OAuth connect URL |
| [**getCampaignManagerConnectUrl()**](ConnectApi.md#getCampaignManagerConnectUrl) | **GET** /v1/connect/campaignmanager360 | Get Campaign Manager 360 OAuth connect URL |
| [**getConnectCustomDomain()**](ConnectApi.md#getConnectCustomDomain) | **GET** /v1/connect/custom-domains/{domainId} | Get a custom domain |
| [**getConnectHandoff()**](ConnectApi.md#getConnectHandoff) | **GET** /v1/connect/handoffs/{handoffId} | Get a phone handoff |
| [**getConnectUrl()**](ConnectApi.md#getConnectUrl) | **GET** /v1/connect/{platform} | Get OAuth connect URL |
| [**getConnectWelcomeScreen()**](ConnectApi.md#getConnectWelcomeScreen) | **GET** /v1/connect/welcome-screen | Get the saved welcome screen |
| [**getEmailConnectUrl()**](ConnectApi.md#getEmailConnectUrl) | **GET** /v1/connect/email | Get a hosted link to connect any mailbox |
| [**getFacebookPages()**](ConnectApi.md#getFacebookPages) | **GET** /v1/accounts/{accountId}/facebook-page | List Facebook pages |
| [**getGmbLocations()**](ConnectApi.md#getGmbLocations) | **GET** /v1/accounts/{accountId}/gmb-locations | List Google Business Profile locations |
| [**getGohighlevelConnectUrl()**](ConnectApi.md#getGohighlevelConnectUrl) | **GET** /v1/connect/gohighlevel | Get LeadConnector OAuth connect URL |
| [**getGoogleAnalyticsConnectUrl()**](ConnectApi.md#getGoogleAnalyticsConnectUrl) | **GET** /v1/connect/googleanalytics | Get Google Analytics OAuth connect URL |
| [**getGoogleSearchConsoleConnectUrl()**](ConnectApi.md#getGoogleSearchConsoleConnectUrl) | **GET** /v1/connect/googlesearchconsole | Get Google Search Console OAuth connect URL |
| [**getHubSpotConnectUrl()**](ConnectApi.md#getHubSpotConnectUrl) | **GET** /v1/connect/hubspot | Get HubSpot OAuth connect URL |
| [**getLinkedInOrganizations()**](ConnectApi.md#getLinkedInOrganizations) | **GET** /v1/accounts/{accountId}/linkedin-organizations | List LinkedIn orgs |
| [**getOAuthApp()**](ConnectApi.md#getOAuthApp) | **GET** /v1/connect/oauth-apps/{appId} | Get an OAuth app |
| [**getOrgConnection()**](ConnectApi.md#getOrgConnection) | **GET** /v1/org-connections/{orgConnectionId} | Get an organization connection |
| [**getPageWebhookSubscription()**](ConnectApi.md#getPageWebhookSubscription) | **GET** /v1/accounts/{accountId}/webhook-subscription | Read an account&#39;s webhook subscription |
| [**getPendingOAuthData()**](ConnectApi.md#getPendingOAuthData) | **GET** /v1/connect/pending-data | Get pending OAuth data |
| [**getPinterestBoards()**](ConnectApi.md#getPinterestBoards) | **GET** /v1/accounts/{accountId}/pinterest-boards | List Pinterest boards |
| [**getRedditFlairs()**](ConnectApi.md#getRedditFlairs) | **GET** /v1/accounts/{accountId}/reddit-flairs | List subreddit flairs |
| [**getRedditSubreddits()**](ConnectApi.md#getRedditSubreddits) | **GET** /v1/accounts/{accountId}/reddit-subreddits | List Reddit subreddits |
| [**getSalesforceConnectUrl()**](ConnectApi.md#getSalesforceConnectUrl) | **GET** /v1/connect/salesforce | Get Salesforce OAuth connect URL |
| [**getShopifyConnectUrl()**](ConnectApi.md#getShopifyConnectUrl) | **GET** /v1/connect/shopify | Get Shopify OAuth connect URL |
| [**getStripeConnectUrl()**](ConnectApi.md#getStripeConnectUrl) | **GET** /v1/connect/stripe | Get Stripe connect URL |
| [**getSubredditRules()**](ConnectApi.md#getSubredditRules) | **GET** /v1/accounts/{accountId}/reddit-subreddits/{subreddit}/rules | Get subreddit rules |
| [**getTelegramConnectStatus()**](ConnectApi.md#getTelegramConnectStatus) | **GET** /v1/connect/telegram | Generate Telegram code |
| [**getWebflowConnectUrl()**](ConnectApi.md#getWebflowConnectUrl) | **GET** /v1/connect/webflow | Get Webflow OAuth URL |
| [**getWechatConnectUrl()**](ConnectApi.md#getWechatConnectUrl) | **GET** /v1/connect/wechat | Get WeChat QR authorization URL |
| [**getWechatIpWhitelist()**](ConnectApi.md#getWechatIpWhitelist) | **GET** /v1/connect/wechat/ip-whitelist | Get WeChat IP whitelist |
| [**getWhatsAppSdkConfig()**](ConnectApi.md#getWhatsAppSdkConfig) | **GET** /v1/connect/whatsapp/sdk-config | Get Embedded Signup SDK config |
| [**getWixConnectUrl()**](ConnectApi.md#getWixConnectUrl) | **GET** /v1/connect/wix | Get Wix site install URL |
| [**getWordPressAuthUrl()**](ConnectApi.md#getWordPressAuthUrl) | **GET** /v1/connect/wordpress | Get WordPress.com OAuth connect URL |
| [**getYoutubeCaptions()**](ConnectApi.md#getYoutubeCaptions) | **GET** /v1/accounts/{accountId}/youtube-captions | Get a YouTube video transcript |
| [**getYoutubePlaylists()**](ConnectApi.md#getYoutubePlaylists) | **GET** /v1/accounts/{accountId}/youtube-playlists | List YouTube playlists |
| [**handleOAuthCallback()**](ConnectApi.md#handleOAuthCallback) | **POST** /v1/connect/{platform} | Complete OAuth callback |
| [**initiateTelegramConnect()**](ConnectApi.md#initiateTelegramConnect) | **POST** /v1/connect/telegram | Connect Telegram directly |
| [**listCampaignManagerProfiles()**](ConnectApi.md#listCampaignManagerProfiles) | **GET** /v1/connect/campaignmanager360/profiles | List Campaign Manager 360 profiles for a pending connect |
| [**listConnectCustomDomains()**](ConnectApi.md#listConnectCustomDomains) | **GET** /v1/connect/custom-domains | List the workspace&#39;s custom domains |
| [**listFacebookPages()**](ConnectApi.md#listFacebookPages) | **GET** /v1/connect/facebook/select-page | List Facebook pages |
| [**listGoogleAnalyticsProperties()**](ConnectApi.md#listGoogleAnalyticsProperties) | **GET** /v1/connect/googleanalytics/properties | List Google Analytics properties for a pending connect |
| [**listGoogleBusinessCategories()**](ConnectApi.md#listGoogleBusinessCategories) | **GET** /v1/accounts/{accountId}/gmb-categories | List Google Business Profile categories |
| [**listGoogleBusinessLocations()**](ConnectApi.md#listGoogleBusinessLocations) | **GET** /v1/connect/googlebusiness/locations | List Google Business Profile locations |
| [**listGoogleSearchConsoleSites()**](ConnectApi.md#listGoogleSearchConsoleSites) | **GET** /v1/connect/googlesearchconsole/sites | List Search Console sites for a pending connect |
| [**listInstagramPages()**](ConnectApi.md#listInstagramPages) | **GET** /v1/connect/instagram/select-account | List Pages with a linked Instagram account |
| [**listLinkedInOrganizations()**](ConnectApi.md#listLinkedInOrganizations) | **GET** /v1/connect/linkedin/organizations | List LinkedIn orgs |
| [**listOAuthApps()**](ConnectApi.md#listOAuthApps) | **GET** /v1/connect/oauth-apps | List your OAuth apps |
| [**listOrgConnectionUsers()**](ConnectApi.md#listOrgConnectionUsers) | **GET** /v1/org-connections/{orgConnectionId}/users | List an organization&#39;s users |
| [**listOrgConnections()**](ConnectApi.md#listOrgConnections) | **GET** /v1/org-connections | List organization connections |
| [**listPinterestBoardsForSelection()**](ConnectApi.md#listPinterestBoardsForSelection) | **GET** /v1/connect/pinterest/select-board | List Pinterest boards |
| [**listSlackChannels()**](ConnectApi.md#listSlackChannels) | **GET** /v1/connect/slack | List Slack channels for the channel picker |
| [**listSnapchatProfiles()**](ConnectApi.md#listSnapchatProfiles) | **GET** /v1/connect/snapchat/select-profile | List Snapchat profiles |
| [**listWhatsAppPhoneNumbers()**](ConnectApi.md#listWhatsAppPhoneNumbers) | **GET** /v1/connect/whatsapp/select-phone-number | List numbers for selection |
| [**resyncPageWebhookSubscription()**](ConnectApi.md#resyncPageWebhookSubscription) | **POST** /v1/accounts/{accountId}/webhook-subscription | Re-subscribe an account to Zernio&#39;s webhooks |
| [**searchGoogleBusinessLocations()**](ConnectApi.md#searchGoogleBusinessLocations) | **POST** /v1/accounts/{accountId}/gmb-locations/search | Search existing Google listings |
| [**selectCampaignManagerProfile()**](ConnectApi.md#selectCampaignManagerProfile) | **POST** /v1/connect/campaignmanager360/select-profile | Connect the chosen Campaign Manager 360 profile |
| [**selectFacebookPage()**](ConnectApi.md#selectFacebookPage) | **POST** /v1/connect/facebook/select-page | Select Facebook page |
| [**selectGoogleAnalyticsProperty()**](ConnectApi.md#selectGoogleAnalyticsProperty) | **POST** /v1/connect/googleanalytics/select-property | Connect the chosen Google Analytics property |
| [**selectGoogleBusinessLocation()**](ConnectApi.md#selectGoogleBusinessLocation) | **POST** /v1/connect/googlebusiness/select-location | Select Google Business Profile location |
| [**selectGoogleSearchConsoleSite()**](ConnectApi.md#selectGoogleSearchConsoleSite) | **POST** /v1/connect/googlesearchconsole/select-site | Connect the chosen Search Console site |
| [**selectInstagramAccount()**](ConnectApi.md#selectInstagramAccount) | **POST** /v1/connect/instagram/select-account | Select the Page whose Instagram account to connect |
| [**selectLinkedInOrganization()**](ConnectApi.md#selectLinkedInOrganization) | **POST** /v1/connect/linkedin/select-organization | Select LinkedIn org |
| [**selectPinterestBoard()**](ConnectApi.md#selectPinterestBoard) | **POST** /v1/connect/pinterest/select-board | Select Pinterest board |
| [**selectSnapchatProfile()**](ConnectApi.md#selectSnapchatProfile) | **POST** /v1/connect/snapchat/select-profile | Select Snapchat profile |
| [**setRedditPostFlair()**](ConnectApi.md#setRedditPostFlair) | **POST** /v1/accounts/{accountId}/reddit-flairs | Set Reddit post flair |
| [**startMicrosoftAdminConsent()**](ConnectApi.md#startMicrosoftAdminConsent) | **GET** /v1/connect/microsoft/admin-consent | Admin-consent link for a Microsoft tenant |
| [**testOAuthApp()**](ConnectApi.md#testOAuthApp) | **POST** /v1/connect/oauth-apps/{appId}/test | Check an OAuth app&#39;s keys |
| [**updateConnectCustomDomain()**](ConnectApi.md#updateConnectCustomDomain) | **PATCH** /v1/connect/custom-domains/{domainId} | Turn a custom domain on or off for connect |
| [**updateConnectWelcomeScreen()**](ConnectApi.md#updateConnectWelcomeScreen) | **PUT** /v1/connect/welcome-screen | Save the welcome screen |
| [**updateFacebookPage()**](ConnectApi.md#updateFacebookPage) | **PUT** /v1/accounts/{accountId}/facebook-page | Update Facebook page |
| [**updateGmbLocation()**](ConnectApi.md#updateGmbLocation) | **PUT** /v1/accounts/{accountId}/gmb-locations | Update Google Business Profile location |
| [**updateLinkedInOrganization()**](ConnectApi.md#updateLinkedInOrganization) | **PUT** /v1/accounts/{accountId}/linkedin-organization | Switch LinkedIn account type |
| [**updateOAuthApp()**](ConnectApi.md#updateOAuthApp) | **PATCH** /v1/connect/oauth-apps/{appId} | Update an OAuth app |
| [**updateOrgConnection()**](ConnectApi.md#updateOrgConnection) | **PATCH** /v1/org-connections/{orgConnectionId} | Update an organization connection |
| [**updatePinterestBoards()**](ConnectApi.md#updatePinterestBoards) | **PUT** /v1/accounts/{accountId}/pinterest-boards | Set default Pinterest board |
| [**updateRedditSubreddits()**](ConnectApi.md#updateRedditSubreddits) | **PUT** /v1/accounts/{accountId}/reddit-subreddits | Set default subreddit |
| [**updateYoutubeDefaultPlaylist()**](ConnectApi.md#updateYoutubeDefaultPlaylist) | **PUT** /v1/accounts/{accountId}/youtube-playlists | Set default YouTube playlist |
| [**verifyConnectCustomDomain()**](ConnectApi.md#verifyConnectCustomDomain) | **POST** /v1/connect/custom-domains/{domainId}/verify | Check a custom domain&#39;s DNS records now |
| [**verifyOrgConnection()**](ConnectApi.md#verifyOrgConnection) | **POST** /v1/org-connections/{orgConnectionId}/verify | Verify an organization connection |
| [**voteRedditThing()**](ConnectApi.md#voteRedditThing) | **POST** /v1/accounts/{accountId}/reddit-vote | Vote on a Reddit post or comment |


## `addOrgConnectionMailbox()`

```php
addOrgConnectionMailbox($org_connection_id, $add_org_connection_mailbox_request): \Zernio\Model\InlineObject3
```

Add a mailbox from an organization connection

Adds one mailbox from an active organization connection, with no sign-in from its user. It becomes a `google` or `microsoft` account on the connection's profile and works with every email, calendar, files and contacts endpoint.  `201` for a new account, `200` when the address was already on the profile and now runs on the organization grant. `account.connected` fires.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$org_connection_id = 'org_connection_id_example'; // string
$add_org_connection_mailbox_request = new \Zernio\Model\AddOrgConnectionMailboxRequest(); // \Zernio\Model\AddOrgConnectionMailboxRequest

try {
    $result = $apiInstance->addOrgConnectionMailbox($org_connection_id, $add_org_connection_mailbox_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->addOrgConnectionMailbox: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **org_connection_id** | **string**|  | |
| **add_org_connection_mailbox_request** | [**\Zernio\Model\AddOrgConnectionMailboxRequest**](../Model/AddOrgConnectionMailboxRequest.md)|  | |

### Return type

[**\Zernio\Model\InlineObject3**](../Model/InlineObject3.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `assignGoogleBusinessLocation()`

```php
assignGoogleBusinessLocation($account_id, $assign_google_business_location_request): \Zernio\Model\AssignGoogleBusinessLocation200Response
```

Assign Google Business Profile location to another profile

Connect a Google Business Profile location onto a DIFFERENT profile by reusing the OAuth grant from an already-connected Google Business Profile account, with no browser and no re-authorization.  Built for agencies whose single Google account has manager access to many client locations and who run one profile per client:  1. Connect one location the normal way (browser OAuth). 2. Bulk-assign the rest onto each client's profile via this endpoint.  ### Parameters  - The path `accountId` is a SOURCE connected Google Business Profile account (the token holder). - The body `profileId` is the TARGET profile, which may already hold other locations.  Assigning a location the target profile already holds refreshes that account.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | A source connected Google Business Profile account whose OAuth grant is reused.
$assign_google_business_location_request = {"profileId":"507f1f77bcf86cd799439011","selectedLocationId":"locations/12345678901234567890","googleAccountId":"accounts/123456789"}; // \Zernio\Model\AssignGoogleBusinessLocationRequest

try {
    $result = $apiInstance->assignGoogleBusinessLocation($account_id, $assign_google_business_location_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->assignGoogleBusinessLocation: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| A source connected Google Business Profile account whose OAuth grant is reused. | |
| **assign_google_business_location_request** | [**\Zernio\Model\AssignGoogleBusinessLocationRequest**](../Model/AssignGoogleBusinessLocationRequest.md)|  | |

### Return type

[**\Zernio\Model\AssignGoogleBusinessLocation200Response**](../Model/AssignGoogleBusinessLocation200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `completeMetaAdsBusinessLogin()`

```php
completeMetaAdsBusinessLogin($state, $code, $error)
```

Complete Meta business login

Finishes a Meta business login after the user approves access, connects the Meta ads account and sends them back to your app.  This is the Facebook Login for Business redirect target. Meta supplies the single-use authorization code and the authenticated state returned by connectAds. No bearer token is sent by the browser.  The state expires after 30 minutes and binds the user, profile, Page selection and ad-account scope.  ### Outcomes  - Success reconnects only metaads and redirects to the original redirect_url. - Invalid state returns 400. - Inaccessible profiles or missing ads access cannot connect. - Dashboard logins with several Pages redirect to the Facebook Page picker with an encrypted selectionToken valid for ten minutes. Listing and selecting require the initiating user and current profile access.  No plaintext platform token is returned to the browser.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$state = ENCRYPTED_STATE; // string | Authenticated state from the initial connectAds response.
$code = 'code_example'; // string | Single-use authorization code returned by Meta.
$error = 'error_example'; // string | Meta authorization error when the user declines the dialog.

try {
    $apiInstance->completeMetaAdsBusinessLogin($state, $code, $error);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->completeMetaAdsBusinessLogin: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **state** | **string**| Authenticated state from the initial connectAds response. | |
| **code** | **string**| Single-use authorization code returned by Meta. | [optional] |
| **error** | **string**| Meta authorization error when the user declines the dialog. | [optional] |

### Return type

void (empty response body)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `completeTelegramConnect()`

```php
completeTelegramConnect($code): \Zernio\Model\CompleteTelegramConnect200Response
```

Check Telegram status

Poll this endpoint to check if a Telegram access code has been used to connect a channel/group. Recommended polling interval: 3 seconds. Status values: pending (waiting for user), connected (channel/group linked), expired (generate a new code).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$code = ZRN-ABC123; // string | The access code to check status for

try {
    $result = $apiInstance->completeTelegramConnect($code);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->completeTelegramConnect: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **code** | **string**| The access code to check status for | |

### Return type

[**\Zernio\Model\CompleteTelegramConnect200Response**](../Model/CompleteTelegramConnect200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `completeWhatsAppPhoneSelection()`

```php
completeWhatsAppPhoneSelection($complete_whats_app_phone_selection_request, $x_connect_token, $x_temp_token): \Zernio\Model\CompleteWhatsAppPhoneSelection200Response
```

Complete number selection

Bind a specific WhatsApp phone number to the Zernio profile after the user picks one from `listWhatsAppPhoneNumbers`. Exchanges the short-lived OAuth token for a long-lived token, subscribes the WABA to webhooks, and creates the SocialAccount.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$complete_whats_app_phone_selection_request = {"profileId":"6507a1b2c3d4e5f6a7b8c9d0","phoneNumberId":"1875844705851813","wabaId":"317766992490131","tempToken":"EAABsbCS...short-lived-token"}; // \Zernio\Model\CompleteWhatsAppPhoneSelectionRequest
$x_connect_token = 'x_connect_token_example'; // string | Alternative auth for API users' end customers
$x_temp_token = 'x_temp_token_example'; // string | The OAuth user token, in place of the tempToken query parameter. Prefer it: a query string is written to request logs along the way.

try {
    $result = $apiInstance->completeWhatsAppPhoneSelection($complete_whats_app_phone_selection_request, $x_connect_token, $x_temp_token);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->completeWhatsAppPhoneSelection: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **complete_whats_app_phone_selection_request** | [**\Zernio\Model\CompleteWhatsAppPhoneSelectionRequest**](../Model/CompleteWhatsAppPhoneSelectionRequest.md)|  | |
| **x_connect_token** | **string**| Alternative auth for API users&#39; end customers | [optional] |
| **x_temp_token** | **string**| The OAuth user token, in place of the tempToken query parameter. Prefer it: a query string is written to request logs along the way. | [optional] |

### Return type

[**\Zernio\Model\CompleteWhatsAppPhoneSelection200Response**](../Model/CompleteWhatsAppPhoneSelection200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `configureTikTokAdsBrandIdentity()`

```php
configureTikTokAdsBrandIdentity($configure_tik_tok_ads_brand_identity_request): \Zernio\Model\ConfigureTikTokAdsBrandIdentity200Response
```

Set TikTok brand identity

Set or update the Brand Identity (display name + avatar) for a `tiktokads` SocialAccount.  TikTok requires every ad to carry an `identity_id + identity_type` pair. The Brand Identity is the CUSTOMIZED_USER alternative to attributing ads to a real @username (TT_USER).  ### What this route does  1. Uploads the supplied image to TikTok. 2. Creates the identity via `/v2/identity/create/`. 3. Caches the resulting `identity_id` on the account, so subsequent `POST /v1/ads/create` calls can opt into it via `identityType: 'CUSTOMIZED_USER'`.  ### Linked accounts  Configurable on every `tiktokads` account, including linked-mode ones (those with a posting account on the same profile).  Configuration is idempotent and harmless when posting is also connected. The default ad-create path still prefers TT_USER, and CUSTOMIZED_USER is only used per-ad when the caller explicitly opts in.  ### Updating an identity  TikTok identities are immutable post-creation. Re-saving creates a new identity on TikTok and swaps the cached id. The old identity stays orphaned on TikTok's side (harmless, no billing impact).  Alternative: pass `brandIdentity` directly on `POST /v1/ads/create` to configure on first ad creation in a single round-trip.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$configure_tik_tok_ads_brand_identity_request = new \Zernio\Model\ConfigureTikTokAdsBrandIdentityRequest(); // \Zernio\Model\ConfigureTikTokAdsBrandIdentityRequest

try {
    $result = $apiInstance->configureTikTokAdsBrandIdentity($configure_tik_tok_ads_brand_identity_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->configureTikTokAdsBrandIdentity: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **configure_tik_tok_ads_brand_identity_request** | [**\Zernio\Model\ConfigureTikTokAdsBrandIdentityRequest**](../Model/ConfigureTikTokAdsBrandIdentityRequest.md)|  | |

### Return type

[**\Zernio\Model\ConfigureTikTokAdsBrandIdentity200Response**](../Model/ConfigureTikTokAdsBrandIdentity200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectAdRollAdsCredentials()`

```php
connectAdRollAdsCredentials($connect_ad_roll_ads_credentials_request): \Zernio\Model\ConnectAdRollAdsCredentials200Response
```

Connect AdRoll conversions

Connect an AdRoll advertisable with its Advertisable EID, its Pixel EID and the Server Access Token for the AdRoll Conversions and Events API. The token is stored encrypted.  - Your AdRoll account manager (or AdRoll Customer Support) issues the Server Access Token on request. It is not self-serve, and it is not a Personal Access Token. - Both EIDs are in your AdRoll Pixel code (Analytics, Insights, Website, View Pixel), as `adroll_adv_id` and `adroll_pix_id`. - AdRoll cannot check a token without an event, so it is not checked here. A token AdRoll refuses makes the connection ask to be reconnected.  The account then receives the conversion events you forward to it (`POST /v1/events`, forwarding rules).  - Each event needs the AdRoll click id (`clickIds.adct`) or first-party cookie (`clickIds.adroll_fpc`), `ipAddress` and `sourceUrl`. - `PageView`, `Search`, `AddToCart` and `Purchase` map to AdRoll's events; AdRoll's own event names pass through. - AdRoll has no dedup: send each event once, from the server or the AdRoll Pixel.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_ad_roll_ads_credentials_request = {"accessToken":"SERVER_ACCESS_TOKEN","advertisableEid":"JNMPRDBQL5CVBAIXDLO6JA","pixelEid":"KNAIYSWNWFEIZPHIGNC7GZ","profileId":"6507a1b2c3d4e5f6a7b8c9d0"}; // \Zernio\Model\ConnectAdRollAdsCredentialsRequest

try {
    $result = $apiInstance->connectAdRollAdsCredentials($connect_ad_roll_ads_credentials_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectAdRollAdsCredentials: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_ad_roll_ads_credentials_request** | [**\Zernio\Model\ConnectAdRollAdsCredentialsRequest**](../Model/ConnectAdRollAdsCredentialsRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectAdRollAdsCredentials200Response**](../Model/ConnectAdRollAdsCredentials200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectAds()`

```php
connectAds($platform, $profile_id, $identity_provider, $login_mode, $permission_level, $scopes, $page_id, $account_id, $redirect_url, $headless, $force, $rebind, $ad_account_id, $ad_account_ids, $welcome, $brand_name, $logo_url, $primary_color, $welcome_theme): \Zernio\Model\ConnectAds200Response
```

Connect ads for a platform

Starts connecting a platform's ads account, giving you a dedicated ads connection to manage campaigns without touching posting accounts. It creates a dedicated ads SocialAccount for the specified platform.  Ads accounts appear as regular SocialAccount documents with ads platform values (e.g., metaads, tiktokads) in GET /v1/accounts.  ### Meta business login (opt-in)  Set `loginMode=business` for `facebook` or `instagram` to use Facebook Login for Business and a Business Integration System User token. No posting account is created or required.  This mode always returns an authUrl. It returns 503 when the server has no META_ADS_CONFIG_ID. Complete the dialog in a browser.  The callback creates or reconnects only the metaads account, preserving its ID and history. Non-empty successful subscription results replace subscribedAdAccountIds to remove stale grants; an empty result leaves routing unchanged.  #### Reconnecting  A reconnect is accepted when the new grant shares at least one ad account with the existing connection, so re-running the dialog can add, drop or swap ad accounts.  The existing connection's ad accounts are its scopedAdAccountIds plus the previous grant, or the ad accounts its old token can read when neither is stored.  - A grant with zero overlap is refused before changing the account and redirects with `error=invalid_field_value` and `error_reason=reconnect_mismatch` (disconnect and connect again to switch). - When the previous ad accounts cannot be read at all, it redirects with `error=reconnect_required`.  On an accepted reconnect the scope is rebuilt from the new grant:  - `adAccountIds` passed on the re-auth become the scope. - Otherwise a stored scope keeps its ad accounts that are still granted, plus any granted for the first time. - An unscoped connection follows the new grant.  #### Page selection  Pass `pageId` to select a granted Page for creatives and lead forms. Without it, API integrations reuse the previous Page on a reconnect, or bind the first granted Page on a new connection, even when several Pages were granted.  Every granted Page is listed in metadata.availablePages; change the bound Page with PUT /v1/accounts/{accountId}/facebook-page.  Only a Page outside the grant fails (a pageId you passed, or the previous Page on a reconnect without pageId), with `error_reason=page_not_granted` and the granted Page IDs in `error_message`.  Dashboard session logins use the sole current grant automatically, or open the existing Facebook Page picker for several grants, including reconnects. Selection completes the Meta Ads connection.  Meta requires a business portfolio for business login. A grant with no ad accounts (or without the requested ones) fails with `ad_accounts_not_granted`; create a portfolio (https://www.facebook.com/business/help/1710077379203657) and connect again.  Do not send `force` with loginMode=business: it is ignored, since every business login runs the reconnect checks.  #### Result redirects  Success redirects with connected=metaads, profileId and accountId.  Every failure after Meta's dialog redirects to redirect_url (or the dashboard) with `error`, `platform=metaads`, `error_message`, `request_id` and `stage`, plus `is_user_fixable` and `error_reason` when known. `error` is the API error code:  - `invalid_field_value`, with `error_reason`:   - `no_pages_granted`: no Page ticked   - `page_not_granted`: pageId not in the grant   - `ad_accounts_not_granted`: no ad account granted, or not the requested ones (often no business portfolio)   - `reconnect_mismatch`: the grant shares no ad account with the existing connection - `reconnect_account_mismatch`: a `rebind=true` login does not reach the connection's ad account, business or (when it stores neither) Page - `reconnect_required`, `ads_addon_required`, `payment_required` and the profile gates of GET /v1/connect/{platform} - `invalid_state` with `error_reason=state_expired`: after the 30-minute window - `connection_failed`: Meta refuses the code (e.g. a replayed callback) - `meta_ads_authorization_denied`: a denial in the dialog, with the `platform_error*` params  Only a state that cannot be decrypted at all still answers 400 JSON, since it names no redirect_url.  #### Tokens  Business login reports metadata.tokenType=system-user in GET /v1/accounts. Meta sends no expiry, so tokenExpiresAt is absent, and the token is never refreshed. Meta can still revoke it (code 190, subcode 460, 464 or 465, rarely): listen for account.disconnected.  Subsequent classic requests can change the ad-account scope using the business token. force=true (or disconnecting the business connection first) switches the profile to the standard Facebook login; the ads account is then held by the user token.  When the profile's accounts are already one per ad account of a single business login, `adAccountIds` adds an account per new entry. Existing accounts are never de-scoped: disconnect an account to remove its ad account.  With several of those accounts, disconnect each of them instead of passing force=true to switch to the standard Facebook login.  ### Same-token platforms (facebook, instagram, linkedin, pinterest)  The ads SocialAccount (metaads, linkedinads, pinterestads) reuses the OAuth token of the parent posting account, but only when:  - an active parent exists, and - its login asked for the ads permissions: ads_management and ads_read for facebook and instagram, r_ads and rw_ads for linkedin, ads:read and ads:write for pinterest. A read-only ads connection needs only the read one.  In that case no extra OAuth happens and the response is alreadyConnected: true.  When no such parent exists, or the scopes are missing, the endpoint returns an authUrl and a full OAuth round trip is required.  The exception is a linkedin or pinterest ads account that already works: it keeps its own login and answers alreadyConnected, unless accountId names another posting account or scopes asks for more access than it has.  Errors:  - 400 RECONNECT_REQUIRED: a parent exists but carries no token usable for ad accounts - 403 ADS_ADDON_REQUIRED: no ads access (independently of the branch) - 402 PAYMENT_REQUIRED: the billing gate is closed (independently of the branch)  #### Meta Ads needs a Facebook Page  Connecting Meta Ads (via facebook or instagram) requires a Facebook Page. Not because the ad account is read through a Page, but because both parent posting accounts are:  - the facebook flow only offers Pages you manage - the instagram flow with loginMethod=facebook_login only offers Instagram accounts linked to one of those Pages  Without a Page there is no parent account to inherit a token from. A user who manages no Facebook Page cannot complete this connection, and the facebook flow ends with error=no_facebook_pages.  ### Separate-token platforms (tiktok, twitter)  Starts the platform-specific marketing API OAuth flow and creates an ads SocialAccount (tiktokads, xads) with its own token. If the ads account already exists, returns alreadyConnected: true.  - twitter (X Ads): accountId is REQUIRED. There's no ads-only mode, because tweets need to be authored by a real X user. - tiktok: accountId is OPTIONAL.  #### TikTok with or without accountId  - With accountId, the new tiktokads account links to that posting account (parentAccountId set), so Spark Ads + standalone ads using the posting TT_USER identity become available. - Without accountId, ads-only mode kicks in: the new tiktokads account has parentAccountId=null and standalone ads use a synthetic CUSTOMIZED_USER (\"Brand Identity\"). Spark Ads are unavailable because TikTok requires a posting account for them.  The Brand Identity is configured separately via PATCH /v1/connect/tiktok-ads (or inline on POST /v1/ads/create via the brandIdentity field).  ### Standalone platforms (googleads)  Starts the Google Ads OAuth flow and creates a standalone ads SocialAccount (googleads) with no parent.  - If the account already exists and has at least one discovered Google Ads customer account, returns alreadyConnected: true. - When the profile's accounts are already one per ad account of a single Google login, it also returns alreadyConnected: true and adds an account per new `adAccountIds` entry. Existing accounts are never de-scoped, and `accountId` is a reused account. - Accounts of several Google logins return an authUrl to sign in again. - When the existing connection has zero customer accounts (metadata.googleAdsCustomerIds is empty) or is flagged needsReconnection, it returns an authUrl instead. Completing it reconnects the same account (same accountId) and re-runs ad account discovery.  Discovery includes the client accounts under every manager (MCC) the Google user can reach. It also includes Google Ads test accounts, which Google always reports with status CLOSED.  When discovery finds no usable customer account, the callback saves nothing and redirects with `error=google_ads_no_ad_accounts`, `platform=googleads` and an `error_message`.  The message names each customer the Google user can reach and why it was left out (for example CUSTOMER_NOT_ENABLED). Sign in with a Google user that has access to the ad account or to its manager account.  When the user unticks the Google Ads permission on Google's consent screen, the callback saves nothing and redirects with `error=missing_google_permissions`, `platform=googleads`, `is_user_fixable=true` and `missing_scopes`.  An existing connection whose token lacks that permission is flagged needsReconnection, and the health endpoints report \"Google Ads permission not granted\". This endpoint then returns an authUrl for it.  ### Standalone platforms (redditads)  Starts the Reddit Ads OAuth flow (Reddit permissions `adsread`, `adsedit` and `adsconversions`) and creates a standalone ads SocialAccount (redditads) with no parent, separate from any organic `reddit` posting account. It is reached only as `redditads` in the path.  If an active Reddit Ads connection already exists on the profile, is not flagged needsReconnection and holds every one of those permissions, returns alreadyConnected: true. Otherwise it returns an authUrl; completing it reconnects the same account (same accountId).  A connection authorized without `adsconversions` keeps managing ads, but:  - the health endpoints list an issue asking to reconnect Reddit Ads and allow every permission - the Conversions API answers 403 `reconnect_required` - this endpoint returns an authUrl for it  Discovery lists every Reddit ad account the Reddit user can reach. The callback redirects with `platform=redditads` and:  - `error=reddit_ads_scope_not_granted`: the user unticks `adsread` or `adsedit` on Reddit's consent screen (nothing is saved) - `error=reddit_ads_no_ad_accounts`: the user reaches no Reddit ad account  Without `redirect_url` the browser lands on the Zernio dashboard's ad account picker for the new connection.  ### Standalone platforms (microsoftads)  Starts the Microsoft Advertising OAuth flow and creates a standalone ads SocialAccount (microsoftads) with no parent. It is reached only as `microsoftads` in the path.  Microsoft Advertising users sign in with a Microsoft account by default. A user who signs in to ads.microsoft.com with Google passes `identityProvider=google`, and the flow runs on Google's consent screen instead.  If an active Microsoft Ads connection already exists on the profile, is not flagged needsReconnection and was signed in with the same identity provider, returns alreadyConnected: true. Otherwise it returns an authUrl; completing it reconnects the same account (same accountId).  Discovery lists every Microsoft Advertising ad account the user can reach. The callback redirects with `platform=microsoftads` and:  - `error=microsoft_ads_scope_not_granted`: the user declines the Microsoft Advertising permission (nothing is saved) - `error=microsoft_ads_unknown_user`: the account that signed in is not a Microsoft Advertising user, for example a Google user connecting without `identityProvider=google` (nothing is saved) - `error=microsoft_ads_no_ad_accounts`: the user reaches no Microsoft Advertising ad account  Without `redirect_url` the browser lands on the Zernio dashboard's ad account picker for the new connection.  ### Standalone platforms (snapchatads)  Starts the Snap Marketing API OAuth flow and creates a standalone ads SocialAccount (snapchatads) with no parent. It is reached only as `snapchatads` in the path.  A profile that already sends conversions through a pasted Snap Pixel token (POST /v1/connect/snapchat-ads/credentials) keeps that connection: the OAuth upgrades it in place (same accountId) and conversions keep flowing to the same pixel.  Discovery lists every ad account of every Snapchat organization the user belongs to. The callback redirects with `platform=snapchatads` and:  - `error=snapchat_ads_auth_failed`: the user declines on Snapchat's consent screen, or Snapchat refuses the sign-in (nothing is saved) - `error=snapchat_ads_access_denied`: the signed-in Zernio user cannot reach the profile the connect was started for - `error=snapchat_ads_no_ad_accounts`: the user reaches no Snapchat ad account  Without `redirect_url` the browser lands on the Zernio dashboard's ad account picker for the new connection.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$platform = 'platform_example'; // string | Platform to connect ads for. Only platforms with ads support are accepted.  In classic mode, `instagram` requires an Instagram account connected with loginMethod=facebook_login whose token carries ads_management and ads_read. With an account connected through the default instagram_login flow no ads account can be created; do not use this value for those accounts.
$profile_id = 'profile_id_example'; // string | Your Zernio profile ID
$identity_provider = google; // string | Microsoft Ads only. How the user signs in to Microsoft Advertising: `google` for a Microsoft Advertising login that is a Google account. `google` on any other platform returns 400 `invalid_field_value`.
$login_mode = business; // string | Meta ads authorization mode. Business login is opt-in for Facebook and Instagram; classic preserves the posting-account flow.
$permission_level = advertise; // string | Business login only. Ad-account permission the connection's system user will hold.  - `full`: asks the owner for Full control (MANAGE). Required to create pixels and other account-level assets through Zernio. - `advertise`: asks for Manage campaigns (ADVERTISE), enough for campaigns, ad sets, creatives, ads, media and reporting. For owners who will not grant billing-level control to an integration.  Either way, Meta only lets a business admin complete the grant. 503 if the advertise configuration is not set up.
$scopes = ads_read; // string | `ads_only` (facebook only) connects full ads access with a consent screen that asks only for the ads permissions. Leaving `scopes` out or passing `ads` keeps the full consent.  - Asked: `pages_show_list` and `pages_read_engagement` (the Page picker), `business_management`, `pages_manage_metadata` (Lead Ads webhooks), `ads_management`, `ads_read`, `leads_retrieval`, `pages_manage_ads` and `instagram_basic`. - Left out: Page posting, comments, messaging and Page insights (`pages_manage_posts`, `pages_manage_engagement`, `pages_read_user_content`, `pages_messaging`, `page_events`, `read_insights`). Ad accounts, campaigns, audiences, lead forms and Instagram placements work as with `ads`. - 400 `INVALID_FIELD_VALUE` (`param: scopes`) on other platforms and with `loginMode=business`. For Instagram ads use `facebook`: both land on the same Meta ads connection. - 409 `INVALID_RESOURCE_STATE` (`param: scopes`) when the profile's Facebook account posts or holds more than ads and must sign in again (`force=true`, or a token that needs a reconnect). Connect with `scopes=ads` instead: without `force`, it reuses that account's token when the token already holds the ads permissions. - A headless connect passes `scopes` from its `select_page` redirect on to `POST /v1/connect/facebook/select-page`.  `ads_read` connects read-only: every ad write through the connection answers 403 `ads_connection_read_only`, and reads and insights work as usual.  - facebook, linkedin and pinterest: the platform is asked only for its ads read scopes (Meta `ads_read`, LinkedIn `r_ads` and `r_ads_reporting`, Pinterest `ads:read` and `pins:read`) and the scopes every connect on it asks for (Meta `pages_show_list` and `pages_read_engagement`). - googleads, microsoftads, snapchatads, tiktok and twitter have no read-only OAuth scope: the consent screen is the same as for `ads`, and only Zernio enforces read-only. For Amazon Ads pass `scopes=ads_read` on `GET /v1/connect/amazonads`. - 400 `INVALID_FIELD_VALUE` (`param: scopes`) on other platforms and with `loginMode=business`. For Meta use `facebook`: the Instagram variant of the login always asks for Page permissions, and both land on the same Meta ads connection.  A reconnect never narrows: `ads_read` on a full connection keeps it full, and an explicit `ads` gives a read-only one write access. Leaving `scopes` out connects with full access the first time and keeps the connection's access on a reconnect.  When the profile's posting account holds more than `ads_read` and must sign in again, the request answers 409 `INVALID_RESOURCE_STATE` (`param: scopes`). Add `ads_read` to that account first with `GET /v1/connect/{platform}?scopes=<its areas>,ads_read`.
$page_id = 811889972008357; // string | Business login only. Facebook Page ID to select from the token grants for ad creatives and lead forms. A business login must grant at least one Page: a grant without one redirects with error=invalid_field_value and error_reason=no_pages_granted.
$account_id = 'account_id_example'; // string | Existing SocialAccount ID.  - `twitter` (X Ads): required. - `tiktok`: optional. Omit it for ads-only mode (no TikTok posting account linked; ad creation uses a Brand Identity instead of a TT_USER). - Same-token platforms (`facebook`, `instagram`, `linkedin`, `pinterest`): picks which posting account the ads connection uses when the profile holds several of that platform. With one, it can be omitted. - Standalone platforms (`googleads`, `redditads`, `microsoftads`, `snapchatads`): ignored.  On same-token platforms, an id that names no active account of the platform on the profile is ignored. Exception: with `force=true`, when it names the posting account the profile's ads connection hangs off, that account is no longer connected.  In that case the call returns 409 `reconnect_required` instead of reconnecting another account. Reconnect it via GET /v1/connect/{platform} first.
$redirect_url = 'redirect_url_example'; // string | Custom URL the browser is sent to once the OAuth flow finishes. When omitted, the browser lands on the Zernio dashboard. Honored on every ads platform, including the separate-token (`tiktok`, `twitter`) and standalone (`googleads`, `redditads`, `microsoftads`) flows.  MUST be an absolute http(s) URL or a custom app scheme for mobile deeplinks (e.g. myapp://callback). A relative path is rejected with 400 INVALID_REDIRECT_URL.  On success:  - `tiktok`: lands on the URL unchanged. - `twitter`, `googleads`, `redditads`, `microsoftads` and `snapchatads`: append `connected` (the ads platform id: `xads`, `googleads`, `redditads`, `microsoftads` or `snapchatads`), `profileId`, `accountId` (the ads connection) and `username`. - Same-token platforms (`facebook`, `instagram`, `linkedin`, `pinterest`): append `connected`, `profileId`, `accountId`, `username` and, on API-key calls, `connect_token`.  On failure the same error contract applies as on GET /v1/connect/{platform}: `error` and `platform` are always appended, other params are optional, and the value list there is not exhaustive.  On the tiktok, twitter, googleads, redditads, microsoftads and snapchatads flows, `platform` carries the ads platform id (`tiktokads`, `xads`, `googleads`, `redditads`, `microsoftads`, `snapchatads`), not the value used in the request path.
$headless = false; // bool | Enable headless mode (same-token platforms only)
$force = false; // bool | Force a fresh OAuth even when an account already exists.  Normally the endpoint returns `alreadyConnected: true` whenever a connected account is found, keyed off its active state rather than token liveness. On linkedin, a login without the ads permissions gets an `authUrl` instead.  Set `force=true` to skip that check and always receive an `authUrl`. Completing the returned OAuth refreshes the stored token on the existing posting and ads accounts in place.  An `alreadyConnected` response re-runs ad discovery and webhook subscriptions in the background at most once every 15 minutes per ads account (always when the call changes the ad-account scope), so it is not a sync trigger.  To check the connection's health, read GET /v1/ads/accounts?accountId=<ads account ID>.
$rebind = false; // bool | Moves an existing Meta connection to the Facebook user who completes this login, keeping its accountId and history. Only the workspace owner or an admin with access to every profile can rebind, through a dashboard session or a full-scope API key with write access; any other caller gets 403 `insufficient_permissions`.  `accountId` is required (400 `missing_required_field`), and other platforms answer 400 `invalid_field_value`.  With `loginMode=business` (facebook or instagram), `accountId` is the Meta Ads connection to move (404 `account_not_found` when it is not one on this profile). On the classic login (facebook only), it is the profile's Facebook account to move (400 `invalid_field_value` otherwise).  Nothing changes unless the new login reaches what the connection stores. With business login, that is the connection's own ad account on a connection per ad account, else its business or one of its known ad accounts, and its Page only when it stores none of those.  Otherwise business login redirects with `error=reconnect_account_mismatch`. On the classic login the same Page must be picked, else POST /v1/connect/facebook/select-page answers 409 `reconnect_account_mismatch`.
$ad_account_id = act_1330190928038136; // string | Scopes ad sync to a single platform ad account. Without it, sync covers every ad account the connected token can see. For multiple accounts use `adAccountIds` instead.  Supported on:  - `facebook`/`instagram` (Meta): `act_<digits>`. - `linkedin`: bare numeric sponsored-account id. - `googleads`: bare customer id digits. - `redditads`: Reddit ad account id, `a2_<id>` or `t2_<id>`. - `microsoftads`: bare numeric account id (the Id, not the account number). - `snapchatads`: Snapchat ad account UUID. - `twitter` (X Ads): base36 account id. - `tiktok` (TikTok Ads): numeric advertiser id.  `pinterest` has no ads discovery, so it ignores it.  **Meta validation** against the connected token:  - An id the token cannot see returns 400 `invalid_field_value`. - An id it can see but that Meta marks unusable for ads (disabled, closed, under risk review, settlement pending) returns 400 `ad_account_unusable` with `details.accountStatus` (Meta's `account_status`) and, when Meta gives one, `details.disableReason`. - Unsettled and in-grace accounts are accepted, matching the `selectable` flag of `GET /v1/ads/accounts`.  **Effects**: setting a scope removes already synced ads, campaigns, ad sets and keywords from de-scoped ad accounts. On Meta it also decides which ad accounts Zernio subscribes to ad-account webhooks: only the scoped ones, instead of every ad account the login can reach.  **Through OAuth**: on Meta the scope is kept when this call returns an `authUrl`, so the Meta Ads account created after OAuth is scoped (only its scoped ad accounts synced and subscribed) from the start.  On `googleads`, `redditads`, `microsoftads` and `snapchatads` it is kept through OAuth when `redirect_url` is set, so the new connection syncs only scoped ad accounts from the first sync.  On `tiktok` it is kept through OAuth with or without `redirect_url`. The TikTok Ads connection holds only the scoped advertisers from the first sync, and is named after the first of them. Its `platformUserId` and cached Brand Identity follow that advertiser too.  A TikTok login otherwise reaches every advertiser of every Business Center it belongs to. Advertisers the login does not reach are ignored; when it reaches none of them, the connection keeps every advertiser.  On an existing TikTok Ads connection, ids it does not reach are ignored, and a list it reaches none of returns 400 `invalid_field_value`. A reconnect keeps the stored scope, minus advertisers the new login no longer reaches.  **Reconnects**: business-login reconnects preserve the existing scope; supplied IDs are checked against the new grant. To change the scope after migration, call this endpoint with the IDs and omit loginMode.
$ad_account_ids = array('ad_account_ids_example'); // string[] | Scope ad sync to multiple platform ad accounts (same platform support and id shapes as `adAccountId`). Repeat the param (`?adAccountIds=act_1&adAccountIds=act_2`) or comma-separate (`?adAccountIds=act_1,act_2`).  - Persisted server-side. On a connection not split into one account per ad account, the latest call wins, and de-scoped ad accounts have their synced ads, campaigns, ad sets and keywords removed. - Where ad accounts are already split into one account each, the call only adds accounts for new ids and never removes one (disconnect that account instead). - At most 25 ids per call; more returns 400 `invalid_field_value` (`param: adAccountIds`). - Meta, Google, LinkedIn, X, Reddit, Microsoft, TikTok and Snapchat: the first call with `adAccountIds` (or `adAccountId`) on a connection not split yet turns it into one account per ad account. - The connection keeps its `accountId` for the first id. Each other id gets its own account with the same token, listed in GET /v1/accounts. - If the profile already holds an account for that first ad account (an earlier connect), that account is deleted and replaced by the connection: its posts move to the connection and its old `accountId` returns 404. - On Meta only the scoped ad accounts get webhook subscriptions, including when the call starts a fresh OAuth. - On Meta, ad accounts left out of the scope are unsubscribed from Zernio's ad-account webhooks (unless another connection still holds them) and are no longer stored, so syncs do not add them back. `GET /v1/ads/accounts` lists them (`selected: false`) only with `live=true`; passing them again reselects them. - On TikTok, advertisers left out of the scope are no longer synced or stored either, and are listed (`selected: false`) only with `live=true`. - On TikTok, pixels, tracking tags, offline events, targeting search and Brand Identity default to the first selected advertiser. A TikTok Ads connection with no scope keeps every advertiser the login reaches, as before. - Omitting both `adAccountId` and `adAccountIds` keeps any previously persisted scope unchanged (no scope means every reachable ad account).
$welcome = True; // bool | When `true`, `authUrl` opens on the Zernio-hosted welcome screen with your brand, as on GET /v1/connect/{platform}, naming the ads platform (\"<brandName> wants to connect to your Meta Ads\").  - With no `redirect_url`, the flow ends on the branded result page instead of the Zernio dashboard. - Shown only with `welcome=true`: the workspace's saved \"on by default\" (`PUT /v1/connect/welcome-screen`) applies to GET /v1/connect/{platform} only, so ads links behave as before unless you opt in. The saved brand still fills in what the call leaves out. - Without `adAccountId` or `adAccountIds`, on Meta, Google, LinkedIn, X, Reddit, Microsoft and TikTok, the user then picks the ad accounts to connect on a branded Zernio-hosted page (skipped when the login reaches only one). On Meta and TikTok that page starts with no ad account selected and offers Select all. - After that page the flow ends on your `redirect_url` with `connected` set to the ads platform and `accountId` to the ads connection. - Cannot be combined with `headless=true` (400 `INVALID_FIELD_VALUE`). - Responses with `alreadyConnected: true` carry no `authUrl`, so they show no screen.
$brand_name = 'brand_name_example'; // string | Welcome screen only: your product name in its heading. Same rules as on GET /v1/connect/{platform}.
$logo_url = 'logo_url_example'; // string | Welcome screen only: https URL of your square logo. Rejected with 400 `INVALID_FIELD_VALUE` when the welcome screen is not shown.
$primary_color = 'primary_color_example'; // string | Welcome screen only: hex colour (`#RRGGBB`) of its button.
$welcome_theme = 'welcome_theme_example'; // string | Welcome screen only: a URL-encoded JSON object restyling and rewording the welcome screen and the result page, with the keys documented on GET /v1/connect/{platform}. Rejected when the welcome screen is not shown.

try {
    $result = $apiInstance->connectAds($platform, $profile_id, $identity_provider, $login_mode, $permission_level, $scopes, $page_id, $account_id, $redirect_url, $headless, $force, $rebind, $ad_account_id, $ad_account_ids, $welcome, $brand_name, $logo_url, $primary_color, $welcome_theme);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectAds: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **platform** | **string**| Platform to connect ads for. Only platforms with ads support are accepted.  In classic mode, &#x60;instagram&#x60; requires an Instagram account connected with loginMethod&#x3D;facebook_login whose token carries ads_management and ads_read. With an account connected through the default instagram_login flow no ads account can be created; do not use this value for those accounts. | |
| **profile_id** | **string**| Your Zernio profile ID | |
| **identity_provider** | **string**| Microsoft Ads only. How the user signs in to Microsoft Advertising: &#x60;google&#x60; for a Microsoft Advertising login that is a Google account. &#x60;google&#x60; on any other platform returns 400 &#x60;invalid_field_value&#x60;. | [optional] [default to &#39;microsoft&#39;] |
| **login_mode** | **string**| Meta ads authorization mode. Business login is opt-in for Facebook and Instagram; classic preserves the posting-account flow. | [optional] [default to &#39;classic&#39;] |
| **permission_level** | **string**| Business login only. Ad-account permission the connection&#39;s system user will hold.  - &#x60;full&#x60;: asks the owner for Full control (MANAGE). Required to create pixels and other account-level assets through Zernio. - &#x60;advertise&#x60;: asks for Manage campaigns (ADVERTISE), enough for campaigns, ad sets, creatives, ads, media and reporting. For owners who will not grant billing-level control to an integration.  Either way, Meta only lets a business admin complete the grant. 503 if the advertise configuration is not set up. | [optional] [default to &#39;full&#39;] |
| **scopes** | **string**| &#x60;ads_only&#x60; (facebook only) connects full ads access with a consent screen that asks only for the ads permissions. Leaving &#x60;scopes&#x60; out or passing &#x60;ads&#x60; keeps the full consent.  - Asked: &#x60;pages_show_list&#x60; and &#x60;pages_read_engagement&#x60; (the Page picker), &#x60;business_management&#x60;, &#x60;pages_manage_metadata&#x60; (Lead Ads webhooks), &#x60;ads_management&#x60;, &#x60;ads_read&#x60;, &#x60;leads_retrieval&#x60;, &#x60;pages_manage_ads&#x60; and &#x60;instagram_basic&#x60;. - Left out: Page posting, comments, messaging and Page insights (&#x60;pages_manage_posts&#x60;, &#x60;pages_manage_engagement&#x60;, &#x60;pages_read_user_content&#x60;, &#x60;pages_messaging&#x60;, &#x60;page_events&#x60;, &#x60;read_insights&#x60;). Ad accounts, campaigns, audiences, lead forms and Instagram placements work as with &#x60;ads&#x60;. - 400 &#x60;INVALID_FIELD_VALUE&#x60; (&#x60;param: scopes&#x60;) on other platforms and with &#x60;loginMode&#x3D;business&#x60;. For Instagram ads use &#x60;facebook&#x60;: both land on the same Meta ads connection. - 409 &#x60;INVALID_RESOURCE_STATE&#x60; (&#x60;param: scopes&#x60;) when the profile&#39;s Facebook account posts or holds more than ads and must sign in again (&#x60;force&#x3D;true&#x60;, or a token that needs a reconnect). Connect with &#x60;scopes&#x3D;ads&#x60; instead: without &#x60;force&#x60;, it reuses that account&#39;s token when the token already holds the ads permissions. - A headless connect passes &#x60;scopes&#x60; from its &#x60;select_page&#x60; redirect on to &#x60;POST /v1/connect/facebook/select-page&#x60;.  &#x60;ads_read&#x60; connects read-only: every ad write through the connection answers 403 &#x60;ads_connection_read_only&#x60;, and reads and insights work as usual.  - facebook, linkedin and pinterest: the platform is asked only for its ads read scopes (Meta &#x60;ads_read&#x60;, LinkedIn &#x60;r_ads&#x60; and &#x60;r_ads_reporting&#x60;, Pinterest &#x60;ads:read&#x60; and &#x60;pins:read&#x60;) and the scopes every connect on it asks for (Meta &#x60;pages_show_list&#x60; and &#x60;pages_read_engagement&#x60;). - googleads, microsoftads, snapchatads, tiktok and twitter have no read-only OAuth scope: the consent screen is the same as for &#x60;ads&#x60;, and only Zernio enforces read-only. For Amazon Ads pass &#x60;scopes&#x3D;ads_read&#x60; on &#x60;GET /v1/connect/amazonads&#x60;. - 400 &#x60;INVALID_FIELD_VALUE&#x60; (&#x60;param: scopes&#x60;) on other platforms and with &#x60;loginMode&#x3D;business&#x60;. For Meta use &#x60;facebook&#x60;: the Instagram variant of the login always asks for Page permissions, and both land on the same Meta ads connection.  A reconnect never narrows: &#x60;ads_read&#x60; on a full connection keeps it full, and an explicit &#x60;ads&#x60; gives a read-only one write access. Leaving &#x60;scopes&#x60; out connects with full access the first time and keeps the connection&#39;s access on a reconnect.  When the profile&#39;s posting account holds more than &#x60;ads_read&#x60; and must sign in again, the request answers 409 &#x60;INVALID_RESOURCE_STATE&#x60; (&#x60;param: scopes&#x60;). Add &#x60;ads_read&#x60; to that account first with &#x60;GET /v1/connect/{platform}?scopes&#x3D;&lt;its areas&gt;,ads_read&#x60;. | [optional] |
| **page_id** | **string**| Business login only. Facebook Page ID to select from the token grants for ad creatives and lead forms. A business login must grant at least one Page: a grant without one redirects with error&#x3D;invalid_field_value and error_reason&#x3D;no_pages_granted. | [optional] |
| **account_id** | **string**| Existing SocialAccount ID.  - &#x60;twitter&#x60; (X Ads): required. - &#x60;tiktok&#x60;: optional. Omit it for ads-only mode (no TikTok posting account linked; ad creation uses a Brand Identity instead of a TT_USER). - Same-token platforms (&#x60;facebook&#x60;, &#x60;instagram&#x60;, &#x60;linkedin&#x60;, &#x60;pinterest&#x60;): picks which posting account the ads connection uses when the profile holds several of that platform. With one, it can be omitted. - Standalone platforms (&#x60;googleads&#x60;, &#x60;redditads&#x60;, &#x60;microsoftads&#x60;, &#x60;snapchatads&#x60;): ignored.  On same-token platforms, an id that names no active account of the platform on the profile is ignored. Exception: with &#x60;force&#x3D;true&#x60;, when it names the posting account the profile&#39;s ads connection hangs off, that account is no longer connected.  In that case the call returns 409 &#x60;reconnect_required&#x60; instead of reconnecting another account. Reconnect it via GET /v1/connect/{platform} first. | [optional] |
| **redirect_url** | **string**| Custom URL the browser is sent to once the OAuth flow finishes. When omitted, the browser lands on the Zernio dashboard. Honored on every ads platform, including the separate-token (&#x60;tiktok&#x60;, &#x60;twitter&#x60;) and standalone (&#x60;googleads&#x60;, &#x60;redditads&#x60;, &#x60;microsoftads&#x60;) flows.  MUST be an absolute http(s) URL or a custom app scheme for mobile deeplinks (e.g. myapp://callback). A relative path is rejected with 400 INVALID_REDIRECT_URL.  On success:  - &#x60;tiktok&#x60;: lands on the URL unchanged. - &#x60;twitter&#x60;, &#x60;googleads&#x60;, &#x60;redditads&#x60;, &#x60;microsoftads&#x60; and &#x60;snapchatads&#x60;: append &#x60;connected&#x60; (the ads platform id: &#x60;xads&#x60;, &#x60;googleads&#x60;, &#x60;redditads&#x60;, &#x60;microsoftads&#x60; or &#x60;snapchatads&#x60;), &#x60;profileId&#x60;, &#x60;accountId&#x60; (the ads connection) and &#x60;username&#x60;. - Same-token platforms (&#x60;facebook&#x60;, &#x60;instagram&#x60;, &#x60;linkedin&#x60;, &#x60;pinterest&#x60;): append &#x60;connected&#x60;, &#x60;profileId&#x60;, &#x60;accountId&#x60;, &#x60;username&#x60; and, on API-key calls, &#x60;connect_token&#x60;.  On failure the same error contract applies as on GET /v1/connect/{platform}: &#x60;error&#x60; and &#x60;platform&#x60; are always appended, other params are optional, and the value list there is not exhaustive.  On the tiktok, twitter, googleads, redditads, microsoftads and snapchatads flows, &#x60;platform&#x60; carries the ads platform id (&#x60;tiktokads&#x60;, &#x60;xads&#x60;, &#x60;googleads&#x60;, &#x60;redditads&#x60;, &#x60;microsoftads&#x60;, &#x60;snapchatads&#x60;), not the value used in the request path. | [optional] |
| **headless** | **bool**| Enable headless mode (same-token platforms only) | [optional] [default to false] |
| **force** | **bool**| Force a fresh OAuth even when an account already exists.  Normally the endpoint returns &#x60;alreadyConnected: true&#x60; whenever a connected account is found, keyed off its active state rather than token liveness. On linkedin, a login without the ads permissions gets an &#x60;authUrl&#x60; instead.  Set &#x60;force&#x3D;true&#x60; to skip that check and always receive an &#x60;authUrl&#x60;. Completing the returned OAuth refreshes the stored token on the existing posting and ads accounts in place.  An &#x60;alreadyConnected&#x60; response re-runs ad discovery and webhook subscriptions in the background at most once every 15 minutes per ads account (always when the call changes the ad-account scope), so it is not a sync trigger.  To check the connection&#39;s health, read GET /v1/ads/accounts?accountId&#x3D;&lt;ads account ID&gt;. | [optional] [default to false] |
| **rebind** | **bool**| Moves an existing Meta connection to the Facebook user who completes this login, keeping its accountId and history. Only the workspace owner or an admin with access to every profile can rebind, through a dashboard session or a full-scope API key with write access; any other caller gets 403 &#x60;insufficient_permissions&#x60;.  &#x60;accountId&#x60; is required (400 &#x60;missing_required_field&#x60;), and other platforms answer 400 &#x60;invalid_field_value&#x60;.  With &#x60;loginMode&#x3D;business&#x60; (facebook or instagram), &#x60;accountId&#x60; is the Meta Ads connection to move (404 &#x60;account_not_found&#x60; when it is not one on this profile). On the classic login (facebook only), it is the profile&#39;s Facebook account to move (400 &#x60;invalid_field_value&#x60; otherwise).  Nothing changes unless the new login reaches what the connection stores. With business login, that is the connection&#39;s own ad account on a connection per ad account, else its business or one of its known ad accounts, and its Page only when it stores none of those.  Otherwise business login redirects with &#x60;error&#x3D;reconnect_account_mismatch&#x60;. On the classic login the same Page must be picked, else POST /v1/connect/facebook/select-page answers 409 &#x60;reconnect_account_mismatch&#x60;. | [optional] [default to false] |
| **ad_account_id** | **string**| Scopes ad sync to a single platform ad account. Without it, sync covers every ad account the connected token can see. For multiple accounts use &#x60;adAccountIds&#x60; instead.  Supported on:  - &#x60;facebook&#x60;/&#x60;instagram&#x60; (Meta): &#x60;act_&lt;digits&gt;&#x60;. - &#x60;linkedin&#x60;: bare numeric sponsored-account id. - &#x60;googleads&#x60;: bare customer id digits. - &#x60;redditads&#x60;: Reddit ad account id, &#x60;a2_&lt;id&gt;&#x60; or &#x60;t2_&lt;id&gt;&#x60;. - &#x60;microsoftads&#x60;: bare numeric account id (the Id, not the account number). - &#x60;snapchatads&#x60;: Snapchat ad account UUID. - &#x60;twitter&#x60; (X Ads): base36 account id. - &#x60;tiktok&#x60; (TikTok Ads): numeric advertiser id.  &#x60;pinterest&#x60; has no ads discovery, so it ignores it.  **Meta validation** against the connected token:  - An id the token cannot see returns 400 &#x60;invalid_field_value&#x60;. - An id it can see but that Meta marks unusable for ads (disabled, closed, under risk review, settlement pending) returns 400 &#x60;ad_account_unusable&#x60; with &#x60;details.accountStatus&#x60; (Meta&#39;s &#x60;account_status&#x60;) and, when Meta gives one, &#x60;details.disableReason&#x60;. - Unsettled and in-grace accounts are accepted, matching the &#x60;selectable&#x60; flag of &#x60;GET /v1/ads/accounts&#x60;.  **Effects**: setting a scope removes already synced ads, campaigns, ad sets and keywords from de-scoped ad accounts. On Meta it also decides which ad accounts Zernio subscribes to ad-account webhooks: only the scoped ones, instead of every ad account the login can reach.  **Through OAuth**: on Meta the scope is kept when this call returns an &#x60;authUrl&#x60;, so the Meta Ads account created after OAuth is scoped (only its scoped ad accounts synced and subscribed) from the start.  On &#x60;googleads&#x60;, &#x60;redditads&#x60;, &#x60;microsoftads&#x60; and &#x60;snapchatads&#x60; it is kept through OAuth when &#x60;redirect_url&#x60; is set, so the new connection syncs only scoped ad accounts from the first sync.  On &#x60;tiktok&#x60; it is kept through OAuth with or without &#x60;redirect_url&#x60;. The TikTok Ads connection holds only the scoped advertisers from the first sync, and is named after the first of them. Its &#x60;platformUserId&#x60; and cached Brand Identity follow that advertiser too.  A TikTok login otherwise reaches every advertiser of every Business Center it belongs to. Advertisers the login does not reach are ignored; when it reaches none of them, the connection keeps every advertiser.  On an existing TikTok Ads connection, ids it does not reach are ignored, and a list it reaches none of returns 400 &#x60;invalid_field_value&#x60;. A reconnect keeps the stored scope, minus advertisers the new login no longer reaches.  **Reconnects**: business-login reconnects preserve the existing scope; supplied IDs are checked against the new grant. To change the scope after migration, call this endpoint with the IDs and omit loginMode. | [optional] |
| **ad_account_ids** | [**string[]**](../Model/string.md)| Scope ad sync to multiple platform ad accounts (same platform support and id shapes as &#x60;adAccountId&#x60;). Repeat the param (&#x60;?adAccountIds&#x3D;act_1&amp;adAccountIds&#x3D;act_2&#x60;) or comma-separate (&#x60;?adAccountIds&#x3D;act_1,act_2&#x60;).  - Persisted server-side. On a connection not split into one account per ad account, the latest call wins, and de-scoped ad accounts have their synced ads, campaigns, ad sets and keywords removed. - Where ad accounts are already split into one account each, the call only adds accounts for new ids and never removes one (disconnect that account instead). - At most 25 ids per call; more returns 400 &#x60;invalid_field_value&#x60; (&#x60;param: adAccountIds&#x60;). - Meta, Google, LinkedIn, X, Reddit, Microsoft, TikTok and Snapchat: the first call with &#x60;adAccountIds&#x60; (or &#x60;adAccountId&#x60;) on a connection not split yet turns it into one account per ad account. - The connection keeps its &#x60;accountId&#x60; for the first id. Each other id gets its own account with the same token, listed in GET /v1/accounts. - If the profile already holds an account for that first ad account (an earlier connect), that account is deleted and replaced by the connection: its posts move to the connection and its old &#x60;accountId&#x60; returns 404. - On Meta only the scoped ad accounts get webhook subscriptions, including when the call starts a fresh OAuth. - On Meta, ad accounts left out of the scope are unsubscribed from Zernio&#39;s ad-account webhooks (unless another connection still holds them) and are no longer stored, so syncs do not add them back. &#x60;GET /v1/ads/accounts&#x60; lists them (&#x60;selected: false&#x60;) only with &#x60;live&#x3D;true&#x60;; passing them again reselects them. - On TikTok, advertisers left out of the scope are no longer synced or stored either, and are listed (&#x60;selected: false&#x60;) only with &#x60;live&#x3D;true&#x60;. - On TikTok, pixels, tracking tags, offline events, targeting search and Brand Identity default to the first selected advertiser. A TikTok Ads connection with no scope keeps every advertiser the login reaches, as before. - Omitting both &#x60;adAccountId&#x60; and &#x60;adAccountIds&#x60; keeps any previously persisted scope unchanged (no scope means every reachable ad account). | [optional] |
| **welcome** | **bool**| When &#x60;true&#x60;, &#x60;authUrl&#x60; opens on the Zernio-hosted welcome screen with your brand, as on GET /v1/connect/{platform}, naming the ads platform (\&quot;&lt;brandName&gt; wants to connect to your Meta Ads\&quot;).  - With no &#x60;redirect_url&#x60;, the flow ends on the branded result page instead of the Zernio dashboard. - Shown only with &#x60;welcome&#x3D;true&#x60;: the workspace&#39;s saved \&quot;on by default\&quot; (&#x60;PUT /v1/connect/welcome-screen&#x60;) applies to GET /v1/connect/{platform} only, so ads links behave as before unless you opt in. The saved brand still fills in what the call leaves out. - Without &#x60;adAccountId&#x60; or &#x60;adAccountIds&#x60;, on Meta, Google, LinkedIn, X, Reddit, Microsoft and TikTok, the user then picks the ad accounts to connect on a branded Zernio-hosted page (skipped when the login reaches only one). On Meta and TikTok that page starts with no ad account selected and offers Select all. - After that page the flow ends on your &#x60;redirect_url&#x60; with &#x60;connected&#x60; set to the ads platform and &#x60;accountId&#x60; to the ads connection. - Cannot be combined with &#x60;headless&#x3D;true&#x60; (400 &#x60;INVALID_FIELD_VALUE&#x60;). - Responses with &#x60;alreadyConnected: true&#x60; carry no &#x60;authUrl&#x60;, so they show no screen. | [optional] |
| **brand_name** | **string**| Welcome screen only: your product name in its heading. Same rules as on GET /v1/connect/{platform}. | [optional] |
| **logo_url** | **string**| Welcome screen only: https URL of your square logo. Rejected with 400 &#x60;INVALID_FIELD_VALUE&#x60; when the welcome screen is not shown. | [optional] |
| **primary_color** | **string**| Welcome screen only: hex colour (&#x60;#RRGGBB&#x60;) of its button. | [optional] |
| **welcome_theme** | **string**| Welcome screen only: a URL-encoded JSON object restyling and rewording the welcome screen and the result page, with the keys documented on GET /v1/connect/{platform}. Rejected when the welcome screen is not shown. | [optional] |

### Return type

[**\Zernio\Model\ConnectAds200Response**](../Model/ConnectAds200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectAppLovinAdsCredentials()`

```php
connectAppLovinAdsCredentials($connect_app_lovin_ads_credentials_request): \Zernio\Model\ConnectAppLovinAdsCredentials200Response
```

Connect an AppLovin account (not available yet)

**Not available yet.** AppLovin has not given Zernio access to its Campaign Management API, so this call answers 403 `platform_not_available_yet` and saves nothing. The rest of this description is how it will work once AppLovin opens.  Connect an AppLovin account (Axon ads) with the Conversion API key and Event Key from the Keys page of AppLovin Axon Ads Manager, the Campaign Management API key with its account id, or all of them.  Zernio checks each key set with AppLovin before saving it.  - With the conversion keys, the account receives the conversion events you forward to it (`POST /v1/events`, forwarding rules), and its Event Key works as a site tag on tracking sites. - With the Campaign Management keys, Zernio reads, creates and manages the account's campaigns and creative sets (`/v1/ads`). - Connecting the Campaign Management keys to a profile that already has the conversion keys adds them to the same connection. A connection made with the Campaign Management keys only cannot take the conversion keys later: connect all keys together instead.  Add the optional Report Key to sync AppLovin spend. Every few hours Zernio reads spend, impressions and clicks per campaign and creative set for the last 7 days, so AppLovin campaigns show in the ads campaign listings and in campaign results.  Connecting again without a key keeps the one already saved.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_app_lovin_ads_credentials_request = {"apiKey":"axon-conversion-api-key","eventKey":"abc123def456","campaignApiKey":"axon-campaign-management-key","accountId":"123456","profileId":"6507a1b2c3d4e5f6a7b8c9d0"}; // \Zernio\Model\ConnectAppLovinAdsCredentialsRequest

try {
    $result = $apiInstance->connectAppLovinAdsCredentials($connect_app_lovin_ads_credentials_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectAppLovinAdsCredentials: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_app_lovin_ads_credentials_request** | [**\Zernio\Model\ConnectAppLovinAdsCredentialsRequest**](../Model/ConnectAppLovinAdsCredentialsRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectAppLovinAdsCredentials200Response**](../Model/ConnectAppLovinAdsCredentials200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectAttentiveCredentials()`

```php
connectAttentiveCredentials($connect_attentive_credentials_request): \Zernio\Model\ConnectAttentiveCredentials200Response
```

Connect an Attentive company

Connect Attentive with the API key of a custom app (Integrations, Custom apps) that can write Custom Events and eCommerce events.  Zernio reads the key's company from Attentive once to check it, then sends the events you forward to it to Attentive. Connecting the same company again replaces its key.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_attentive_credentials_request = {"apiKey":"attentive-api-key","profileId":"6507a1b2c3d4e5f6a7b8c9d0"}; // \Zernio\Model\ConnectAttentiveCredentialsRequest

try {
    $result = $apiInstance->connectAttentiveCredentials($connect_attentive_credentials_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectAttentiveCredentials: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_attentive_credentials_request** | [**\Zernio\Model\ConnectAttentiveCredentialsRequest**](../Model/ConnectAttentiveCredentialsRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectAttentiveCredentials200Response**](../Model/ConnectAttentiveCredentials200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectAwinCredentials()`

```php
connectAwinCredentials($connect_awin_credentials_request): \Zernio\Model\ConnectAwinCredentials200Response
```

Connect an Awin advertiser

Connect Awin with your advertiser id and an API key (Settings, User settings, API credentials).  Zernio checks the key with one test order (`isTest`, not tracked by Awin) before saving it. Events sent with `testCode` reach Awin the same way.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_awin_credentials_request = {"apiKey":"awin-api-key","advertiserId":"1001","profileId":"6507a1b2c3d4e5f6a7b8c9d0"}; // \Zernio\Model\ConnectAwinCredentialsRequest

try {
    $result = $apiInstance->connectAwinCredentials($connect_awin_credentials_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectAwinCredentials: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_awin_credentials_request** | [**\Zernio\Model\ConnectAwinCredentialsRequest**](../Model/ConnectAwinCredentialsRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectAwinCredentials200Response**](../Model/ConnectAwinCredentials200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectBlueskyCredentials()`

```php
connectBlueskyCredentials($connect_bluesky_credentials_request): \Zernio\Model\ConnectBlueskyCredentials200Response
```

Connect Bluesky account

Connect a Bluesky account using identifier (handle or email) and an app password. To get your userId for the state parameter, call GET /v1/users which includes a currentUserId field.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_bluesky_credentials_request = {"identifier":"yourhandle.bsky.social","appPassword":"xxxx-xxxx-xxxx-xxxx","state":"6507a1b2c3d4e5f6a7b8c9d0-6507a1b2c3d4e5f6a7b8c9d1","redirect_url":"https://yourapp.com/connected"}; // \Zernio\Model\ConnectBlueskyCredentialsRequest

try {
    $result = $apiInstance->connectBlueskyCredentials($connect_bluesky_credentials_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectBlueskyCredentials: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_bluesky_credentials_request** | [**\Zernio\Model\ConnectBlueskyCredentialsRequest**](../Model/ConnectBlueskyCredentialsRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectBlueskyCredentials200Response**](../Model/ConnectBlueskyCredentials200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectChargebeeCredentials()`

```php
connectChargebeeCredentials($connect_chargebee_credentials_request): \Zernio\Model\ConnectChargebeeCredentials200Response
```

Connect a Chargebee site

Connect a Chargebee site with its name (the part of its URL before `.chargebee.com`) and a Full-Access API key (Settings, Configure Chargebee, API Keys). A test site (`<name>-test`) connects the same way.  Zernio checks the key, then registers its own webhook endpoint on the site (`payment_succeeded`, `payment_refunded`, `credit_note_created`). A site holds at most five webhook endpoints.  Chargebee signs no webhook, so the endpoint is protected with basic auth: Zernio generates the password and keeps it and the key encrypted. Disconnecting removes the endpoint; connecting the same profile again replaces both.  Paid invoices and refunds are stored as `Purchase` events (source `chargebee`) and counted in campaign results. They go to the ad platforms only once forwarding is turned on (`PATCH /v1/accounts/{accountId}/chargebee-settings`).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_chargebee_credentials_request = {"site":"acme-test","apiKey":"test_cdHG5wRtYk3eA9pXm2LqZs7vN4bJu8Fw","profileId":"6507a1b2c3d4e5f6a7b8c9d0"}; // \Zernio\Model\ConnectChargebeeCredentialsRequest

try {
    $result = $apiInstance->connectChargebeeCredentials($connect_chargebee_credentials_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectChargebeeCredentials: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_chargebee_credentials_request** | [**\Zernio\Model\ConnectChargebeeCredentialsRequest**](../Model/ConnectChargebeeCredentialsRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectChargebeeCredentials200Response**](../Model/ConnectChargebeeCredentials200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectCriteoAdsCredentials()`

```php
connectCriteoAdsCredentials($connect_criteo_ads_credentials_request): \Zernio\Model\ConnectCriteoAdsCredentials200Response
```

Connect a Criteo partner

Connect a Criteo partner by its partner ID, the account your Criteo OneTag sets. Criteo's server-to-server website events endpoint takes no credential, so nothing secret is stored and nothing is checked with Criteo.  The account then receives the conversion events you forward to it (`POST /v1/events`, forwarding rules). Each event needs the person's `email` (sent SHA-256 hashed), `ipAddress` and `sourceUrl`. `Purchase`, `AddToCart`, `InitiateCheckout`, `AddPaymentInfo`, `ViewContent` and `PageView` are sent as Criteo's events; any other name is refused.  Criteo does not dedupe a server event against the same event from the browser OneTag, so send each event one way only. Your Criteo representative may need to turn on server-to-server events for the partner.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_criteo_ads_credentials_request = {"criteoPartnerId":"12345","profileId":"6507a1b2c3d4e5f6a7b8c9d0"}; // \Zernio\Model\ConnectCriteoAdsCredentialsRequest

try {
    $result = $apiInstance->connectCriteoAdsCredentials($connect_criteo_ads_credentials_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectCriteoAdsCredentials: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_criteo_ads_credentials_request** | [**\Zernio\Model\ConnectCriteoAdsCredentialsRequest**](../Model/ConnectCriteoAdsCredentialsRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectCriteoAdsCredentials200Response**](../Model/ConnectCriteoAdsCredentials200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectCustomEndpointCredentials()`

```php
connectCustomEndpointCredentials($connect_custom_endpoint_credentials_request): \Zernio\Model\ConnectCustomEndpointCredentials200Response
```

Connect a custom endpoint

Connect your own HTTP endpoint as a conversions destination. It then works like any other destination: `GET /v1/ads/conversions/destinations` lists it, forwarding rules send to it with their filters, value rules, dedup and consent, and every send shows in the delivery log.  The `url` must use https, resolve to a public address (private, loopback, link-local and cloud metadata addresses are refused, on every request) and answer without redirecting: redirects are never followed.  Before saving, Zernio posts a test event (`test: true`) to the URL. Nothing is saved unless the endpoint answers it with a 2xx.  Every request is a JSON batch of up to 100 events:  - Signed the Standard Webhooks way: `webhook-id`, `webhook-timestamp` and `webhook-signature` (`v1,` and the base64 HMAC-SHA256 of `{webhook-id}.{webhook-timestamp}.{body}`, keyed with the signing secret). - Emails, phone numbers, external ids, names and addresses arrive SHA-256 hashed after Meta's and Google's normalization. - A 429, a 5xx or no answer is retried. A 2xx body `{\"rejected\":[{\"eventId\":\"...\",\"message\":\"...\"}]}` fails just those events.  One connection per URL in a profile: connecting the same URL again replaces its headers and keeps its signing secret, which the response returns again.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_custom_endpoint_credentials_request = {"url":"https://example.com/zernio/conversions","headers":{"Authorization":"Bearer 3f9c1a7b2d4e"},"profileId":"6507a1b2c3d4e5f6a7b8c9d0"}; // \Zernio\Model\ConnectCustomEndpointCredentialsRequest

try {
    $result = $apiInstance->connectCustomEndpointCredentials($connect_custom_endpoint_credentials_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectCustomEndpointCredentials: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_custom_endpoint_credentials_request** | [**\Zernio\Model\ConnectCustomEndpointCredentialsRequest**](../Model/ConnectCustomEndpointCredentialsRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectCustomEndpointCredentials200Response**](../Model/ConnectCustomEndpointCredentials200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectDiscordChannel()`

```php
connectDiscordChannel($connect_discord_channel_request)
```

Connect a Discord channel

Finalize a Discord connect by binding channels to a profile. Served by a dedicated route, so it is not reachable through POST /v1/connect/{platform}. One connected account per channel: send channelIds to connect several channels of the server at once, or repeat the call with a different channelId.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_discord_channel_request = new \Zernio\Model\ConnectDiscordChannelRequest(); // \Zernio\Model\ConnectDiscordChannelRequest

try {
    $apiInstance->connectDiscordChannel($connect_discord_channel_request);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectDiscordChannel: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_discord_channel_request** | [**\Zernio\Model\ConnectDiscordChannelRequest**](../Model/ConnectDiscordChannelRequest.md)|  | |

### Return type

void (empty response body)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectImpactCredentials()`

```php
connectImpactCredentials($connect_impact_credentials_request): \Zernio\Model\ConnectImpactCredentials200Response
```

Connect an Impact program

Connect impact.com with an access token (Settings, API) that can read Campaigns and write Conversions, the program the conversions count in and the event type they count as.  Zernio lists the account's programs once to check the token, then sends the conversions you forward to it to `<programId>:<eventTypeId>`. Another event type of the same account is another forwarding rule with that `destinationId`.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_impact_credentials_request = {"accountSid":"IRaBcD1234567890","authToken":"impact-auth-token","programId":"12345","eventTypeId":"67890","profileId":"6507a1b2c3d4e5f6a7b8c9d0"}; // \Zernio\Model\ConnectImpactCredentialsRequest

try {
    $result = $apiInstance->connectImpactCredentials($connect_impact_credentials_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectImpactCredentials: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_impact_credentials_request** | [**\Zernio\Model\ConnectImpactCredentialsRequest**](../Model/ConnectImpactCredentialsRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectImpactCredentials200Response**](../Model/ConnectImpactCredentials200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectKlaviyoCredentials()`

```php
connectKlaviyoCredentials($connect_klaviyo_credentials_request): \Zernio\Model\ConnectKlaviyoCredentials200Response
```

Connect a Klaviyo account

Connect Klaviyo with a private API key (Settings, API keys) that has the Events (write) and Accounts (read) scopes.  Zernio reads the key's account once to check it, then sends the events you forward to it (`POST /v1/events`, forwarding rules) to Klaviyo's Events API. Connecting the same account again replaces its key.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_klaviyo_credentials_request = {"apiKey":"pk_0123456789abcdef","profileId":"6507a1b2c3d4e5f6a7b8c9d0"}; // \Zernio\Model\ConnectKlaviyoCredentialsRequest

try {
    $result = $apiInstance->connectKlaviyoCredentials($connect_klaviyo_credentials_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectKlaviyoCredentials: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_klaviyo_credentials_request** | [**\Zernio\Model\ConnectKlaviyoCredentialsRequest**](../Model/ConnectKlaviyoCredentialsRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectKlaviyoCredentials200Response**](../Model/ConnectKlaviyoCredentials200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectLineCredentials()`

```php
connectLineCredentials($connect_line_credentials_request): \Zernio\Model\ConnectLineCredentials200Response
```

Connect LINE Official Account

Connect a LINE Official Account with the Channel ID and Channel secret of its Messaging API channel (LINE Official Account Manager > Settings > Messaging API, also shown in the LINE Developers Console under the channel's Basic settings).  Zernio issues a channel access token, reads the bot's profile and sets the channel's webhook URL for you. A channel has one webhook URL, so if it already pointed somewhere else, that integration stops receiving events; the response names it in `webhook.previousUrl`.  Two settings stay on the customer's side, in LINE Official Account Manager > Settings > Response settings. `nextSteps` in the response lists them:  - Turn on Webhooks. Until it is on, LINE delivers nothing to Zernio. LINE's API cannot turn it on, so Zernio reads it back as `webhook.active`.   When it is `false`, `message` and the first entry of `nextSteps` say to turn it on. `GET /v1/accounts/{accountId}/health` keeps reporting it after connect. - Turn off auto-response and greeting messages.  Reconnecting the same channel on the same profile updates the existing account. To get your userId for the state parameter, call GET /v1/users which includes a currentUserId field.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_line_credentials_request = {"channelId":"2001234567","channelSecret":"0123456789abcdef0123456789abcdef","state":"6507a1b2c3d4e5f6a7b8c9d0-6507a1b2c3d4e5f6a7b8c9d1","redirect_url":"https://yourapp.com/connected"}; // \Zernio\Model\ConnectLineCredentialsRequest

try {
    $result = $apiInstance->connectLineCredentials($connect_line_credentials_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectLineCredentials: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_line_credentials_request** | [**\Zernio\Model\ConnectLineCredentialsRequest**](../Model/ConnectLineCredentialsRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectLineCredentials200Response**](../Model/ConnectLineCredentials200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectMailchimpCredentials()`

```php
connectMailchimpCredentials($connect_mailchimp_credentials_request): \Zernio\Model\ConnectMailchimpCredentials200Response
```

Connect a Mailchimp account

Connect Mailchimp with an API key (Profile, Extras, API keys). The key ends with its data center, such as `-us6`.  Zernio reads the key's account once to check it. Connecting the same account again replaces its key.  Each event you forward to one of its audiences (`POST /v1/events`, forwarding rules) adds the email as a transactional contact when it is new (an existing member keeps its status), tags it with the event name and records the event on it.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_mailchimp_credentials_request = {"apiKey":"0123456789abcdef0123456789abcdef-us6","profileId":"6507a1b2c3d4e5f6a7b8c9d0"}; // \Zernio\Model\ConnectMailchimpCredentialsRequest

try {
    $result = $apiInstance->connectMailchimpCredentials($connect_mailchimp_credentials_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectMailchimpCredentials: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_mailchimp_credentials_request** | [**\Zernio\Model\ConnectMailchimpCredentialsRequest**](../Model/ConnectMailchimpCredentialsRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectMailchimpCredentials200Response**](../Model/ConnectMailchimpCredentials200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectNextdoorAdsCredentials()`

```php
connectNextdoorAdsCredentials($connect_nextdoor_ads_credentials_request): \Zernio\Model\ConnectNextdoorAdsCredentials200Response
```

Connect Nextdoor Ads conversions

Connect a Nextdoor pixel with its pixel ID and a Conversions API access token. The token is stored encrypted.  - Nextdoor must first approve Conversions API access for the advertiser: request it with the Ads and Conversion API Request Form (developer.nextdoor.com/reference/applying-for-access); Nextdoor signs a Conversions API agreement per advertiser. - Once approved, generate the token in Nextdoor Ads Manager under Business Settings, Ads API, Generate token. The pixel ID is under Assets, Pixels. - Nextdoor cannot check a token without an event, so it is not checked here. A token Nextdoor refuses later makes the connection ask to be reconnected.  The pixel then receives the conversion events you forward to it (`POST /v1/events`, forwarding rules).  - Each event needs `clickIds.ndclid` (the Nextdoor click id on the landing URL), an `email` or a US `phone`. Personal details are sent SHA-256 hashed. - `eventId` is sent as Nextdoor's `event_id` and the pixel ID as its `data_source_id`, so the same event from the Nextdoor pixel and from Zernio counts once. - `Purchase`, `Lead`, `CompleteRegistration` (`sign_up`), `AddToCart`, `InitiateCheckout`, `PageView`, `Search`, `ViewContent`, `AddToWishlist` and `Subscribe` map to Nextdoor's names; `custom_conversion_1` to `custom_conversion_10` pass through.  Needs ads access: included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_nextdoor_ads_credentials_request = {"accessToken":"NEXTDOOR_CAPI_ACCESS_TOKEN","nextdoorPixelId":"5b0b9e9a-156a-11ee-be56-0242ac120002","profileId":"6507a1b2c3d4e5f6a7b8c9d0"}; // \Zernio\Model\ConnectNextdoorAdsCredentialsRequest

try {
    $result = $apiInstance->connectNextdoorAdsCredentials($connect_nextdoor_ads_credentials_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectNextdoorAdsCredentials: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_nextdoor_ads_credentials_request** | [**\Zernio\Model\ConnectNextdoorAdsCredentialsRequest**](../Model/ConnectNextdoorAdsCredentialsRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectNextdoorAdsCredentials200Response**](../Model/ConnectNextdoorAdsCredentials200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectOpenAIAdsCredentials()`

```php
connectOpenAIAdsCredentials($connect_open_ai_ads_credentials_request): \Zernio\Model\ConnectOpenAIAdsCredentials200Response
```

Connect an OpenAI Ads account

Connect an OpenAI Ads account using an API key from ChatGPT Ads Manager.  The key grants full campaign write access on OpenAI's side (OpenAI does not offer a read-only key scope).  Zernio uses it to:  - read ads and performance - create and manage campaigns you set up through Zernio (create, status, budget, and cancel)  Campaigns created directly in ChatGPT Ads Manager can still be managed there.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_open_ai_ads_credentials_request = {"apiKey":"sk-ads-xxxxxxxxxxxxxxxxxxxx","profileId":"6507a1b2c3d4e5f6a7b8c9d0","redirect_url":"https://yourapp.com/connected"}; // \Zernio\Model\ConnectOpenAIAdsCredentialsRequest

try {
    $result = $apiInstance->connectOpenAIAdsCredentials($connect_open_ai_ads_credentials_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectOpenAIAdsCredentials: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_open_ai_ads_credentials_request** | [**\Zernio\Model\ConnectOpenAIAdsCredentialsRequest**](../Model/ConnectOpenAIAdsCredentialsRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectOpenAIAdsCredentials200Response**](../Model/ConnectOpenAIAdsCredentials200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectOutbrainAdsCredentials()`

```php
connectOutbrainAdsCredentials($connect_outbrain_ads_credentials_request): \Zernio\Model\ConnectOutbrainAdsCredentials200Response
```

Connect an Outbrain marketer

Connect an Outbrain marketer by its marketer id from Outbrain Amplify. Outbrain's server-to-server pixel takes no credential, so nothing secret is stored and nothing is checked with Outbrain.  The account then receives the conversion events you forward to it (`POST /v1/events`, forwarding rules). Each event needs the Outbrain click ID (`clickIds.ob_click_id`), which the campaign's Track box passes with `ob_click_id={{ob_click_id}}`.  Outbrain counts an event only when its name equals the name of an Event-Based Conversion in Amplify, case included. Rename events in the forwarding rule when they differ.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_outbrain_ads_credentials_request = {"outbrainMarketerId":"00f4b02153ee75f3c9dc4fc128ab0419ab","profileId":"6507a1b2c3d4e5f6a7b8c9d0"}; // \Zernio\Model\ConnectOutbrainAdsCredentialsRequest

try {
    $result = $apiInstance->connectOutbrainAdsCredentials($connect_outbrain_ads_credentials_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectOutbrainAdsCredentials: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_outbrain_ads_credentials_request** | [**\Zernio\Model\ConnectOutbrainAdsCredentialsRequest**](../Model/ConnectOutbrainAdsCredentialsRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectOutbrainAdsCredentials200Response**](../Model/ConnectOutbrainAdsCredentials200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectPaddleCredentials()`

```php
connectPaddleCredentials($connect_paddle_credentials_request): \Zernio\Model\ConnectPaddleCredentials200Response
```

Connect a Paddle account

Connect Paddle Billing with an API key (Developer tools, Authentication) that has the Notification settings (write), Transactions (read) and Customers (read) permissions. A sandbox key connects the sandbox account.  Zernio checks the key, then registers its own webhook on the account and keeps the key and the webhook's signing secret encrypted. Disconnecting removes the webhook; connecting the same account again replaces both.  Paid sales and refunds are stored as `Purchase` events (source `paddle`) and counted in campaign results. They go to the ad platforms only once forwarding is turned on (`PATCH /v1/accounts/{accountId}/paddle-settings`).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_paddle_credentials_request = {"apiKey":"pdl_live_apikey_0000000example000000000000_EXAMPLEKEYDONOTUSE0000_XXX","profileId":"6507a1b2c3d4e5f6a7b8c9d0"}; // \Zernio\Model\ConnectPaddleCredentialsRequest

try {
    $result = $apiInstance->connectPaddleCredentials($connect_paddle_credentials_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectPaddleCredentials: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_paddle_credentials_request** | [**\Zernio\Model\ConnectPaddleCredentialsRequest**](../Model/ConnectPaddleCredentialsRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectPaddleCredentials200Response**](../Model/ConnectPaddleCredentials200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectQuoraAdsCredentials()`

```php
connectQuoraAdsCredentials($connect_quora_ads_credentials_request): \Zernio\Model\ConnectQuoraAdsCredentials200Response
```

Connect Quora Ads conversions

Connect a Quora Ads account with its Account ID and a Conversion API token from Quora Ads Manager (Conversion API tab, Generate Token). The token is stored encrypted.  - Quora cannot check a token without an event, so it is not checked here. A token Quora refuses later makes the connection ask to be reconnected.  The account then receives the conversion events you forward to it (`POST /v1/events`, forwarding rules).  - Each event needs `clickIds.qclid`, the Quora click id of the ad click. The Quora pixel keeps it in the `quora_qclid` cookie. - `eventId` is sent as Quora's `event_id`, so the same event from the Quora pixel and from Zernio counts once. - `Lead` maps to `GenerateLead`; `Purchase`, `CompleteRegistration`, `ViewContent`, `Search`, `AddToCart`, `AddToWishlist`, `InitiateCheckout` and `AddPaymentInfo` keep their names; `Generic` and `AppInstall` pass through.  Needs ads access: included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_quora_ads_credentials_request = {"accessToken":"QUORA_CONVERSION_API_TOKEN","quoraAccountId":"1234567890","profileId":"6507a1b2c3d4e5f6a7b8c9d0"}; // \Zernio\Model\ConnectQuoraAdsCredentialsRequest

try {
    $result = $apiInstance->connectQuoraAdsCredentials($connect_quora_ads_credentials_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectQuoraAdsCredentials: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_quora_ads_credentials_request** | [**\Zernio\Model\ConnectQuoraAdsCredentialsRequest**](../Model/ConnectQuoraAdsCredentialsRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectQuoraAdsCredentials200Response**](../Model/ConnectQuoraAdsCredentials200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectShopifyWithToken()`

```php
connectShopifyWithToken($connect_shopify_with_token_request): \Zernio\Model\ConnectShopifyWithToken200Response
```

Connect a Shopify store with a custom-app Admin token

Token-paste alternative to the OAuth flow: connect a store using the Admin API access token of a custom app the merchant created in their own Shopify admin.  The custom app is created under Settings → Apps and sales channels → Develop apps, with the `read_content`, `write_content`, `read_products` and `write_products` scopes.  Use this when the one-click OAuth connect is unavailable or when your users prefer not to install a third-party app on their store.  - The token is validated against the store before anything is saved. - Custom-app tokens do not expire. - Connecting the same profile to a store again replaces the stored token in place.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_shopify_with_token_request = new \Zernio\Model\ConnectShopifyWithTokenRequest(); // \Zernio\Model\ConnectShopifyWithTokenRequest

try {
    $result = $apiInstance->connectShopifyWithToken($connect_shopify_with_token_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectShopifyWithToken: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_shopify_with_token_request** | [**\Zernio\Model\ConnectShopifyWithTokenRequest**](../Model/ConnectShopifyWithTokenRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectShopifyWithToken200Response**](../Model/ConnectShopifyWithToken200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectSlackChannel()`

```php
connectSlackChannel($connect_slack_channel_request)
```

Connect a Slack channel

Finalize a Slack connect by creating the per-channel account. Served by a dedicated route, so it is not reachable through POST /v1/connect/{platform}. Send pendingDataToken for a first connect (the nonce from the OAuth redirect) or accountId to add another channel to a workspace already connected.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_slack_channel_request = new \Zernio\Model\ConnectSlackChannelRequest(); // \Zernio\Model\ConnectSlackChannelRequest

try {
    $apiInstance->connectSlackChannel($connect_slack_channel_request);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectSlackChannel: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_slack_channel_request** | [**\Zernio\Model\ConnectSlackChannelRequest**](../Model/ConnectSlackChannelRequest.md)|  | |

### Return type

void (empty response body)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectSnapchatAdsCredentials()`

```php
connectSnapchatAdsCredentials($connect_snapchat_ads_credentials_request): \Zernio\Model\ConnectSnapchatAdsCredentials200Response
```

Connect a Snapchat Ads pixel

Connect a Snap Pixel with its Pixel ID and a Conversions API token generated in Snapchat Ads Manager (Business Details, Conversions API Tokens, visible to Organization Admins).  Zernio checks the token against the pixel on Snap's validate endpoint before saving it. The account then receives the conversion events you forward to it (`POST /v1/events`, forwarding rules). Connecting the same pixel again replaces its token.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_snapchat_ads_credentials_request = {"accessToken":"snap-conversions-api-token","pixelId":"1a2b3c4d-5e6f-4a8b-9c0d-1e2f3a4b5c6d","profileId":"6507a1b2c3d4e5f6a7b8c9d0"}; // \Zernio\Model\ConnectSnapchatAdsCredentialsRequest

try {
    $result = $apiInstance->connectSnapchatAdsCredentials($connect_snapchat_ads_credentials_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectSnapchatAdsCredentials: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_snapchat_ads_credentials_request** | [**\Zernio\Model\ConnectSnapchatAdsCredentialsRequest**](../Model/ConnectSnapchatAdsCredentialsRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectSnapchatAdsCredentials200Response**](../Model/ConnectSnapchatAdsCredentials200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectSpotifyAdsCredentials()`

```php
connectSpotifyAdsCredentials($connect_spotify_ads_credentials_request): \Zernio\Model\ConnectSpotifyAdsCredentials200Response
```

Connect Spotify Ads conversions

Connect a Spotify Ads Conversions API connection with its Connection ID and the long-lived access token Spotify Ads Manager generates for it (Events, Connect data source, Conversions API, Generate token; Business Admins only). The token is stored encrypted.  - Spotify cannot check a token without an event, and a new one can take 20 minutes to work, so it is not checked here. - Events Spotify refuses in the first 30 minutes are sent again. After that, a refused token makes the connection ask to be reconnected.  The account then receives the conversion events you forward to it (`POST /v1/events`, forwarding rules).  - Each event needs `ipAddress`, an `email` or a `phone` (both sent SHA-256 hashed). - `eventId` is sent as Spotify's `event_id`, so the same event from the Spotify Pixel and from Zernio counts once. - `PageView`, `ViewContent`, `AddToCart`, `InitiateCheckout`, `Purchase`, `Lead` and `CompleteRegistration` map to Spotify's events; `CUSTOM_EVENT_1` to `CUSTOM_EVENT_5` pass through.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_spotify_ads_credentials_request = {"accessToken":"eyJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ0ZXN0In0.c2lnbmF0dXJl","spotifyConnectionId":"0f8fad5b-d9cb-469f-a165-70867728950e","profileId":"6507a1b2c3d4e5f6a7b8c9d0"}; // \Zernio\Model\ConnectSpotifyAdsCredentialsRequest

try {
    $result = $apiInstance->connectSpotifyAdsCredentials($connect_spotify_ads_credentials_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectSpotifyAdsCredentials: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_spotify_ads_credentials_request** | [**\Zernio\Model\ConnectSpotifyAdsCredentialsRequest**](../Model/ConnectSpotifyAdsCredentialsRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectSpotifyAdsCredentials200Response**](../Model/ConnectSpotifyAdsCredentials200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectTaboolaAdsCredentials()`

```php
connectTaboolaAdsCredentials($connect_taboola_ads_credentials_request): \Zernio\Model\ConnectTaboolaAdsCredentials200Response
```

Connect a Taboola account

Connect a Taboola advertiser account by its numeric Account ID from Taboola Realize. Taboola's S2S postback takes no credential, so with the Account ID alone nothing secret is stored and nothing is checked with Taboola.  The account then receives the conversion events you forward to it (`POST /v1/events`, forwarding rules). Each event needs the Taboola click ID (`clickIds.tblci`).  Send `clientId` and `clientSecret` (the Backstage API credentials your Taboola account manager gives you) to also read the account's results. Zernio checks them with Taboola and stores them encrypted. Connecting again without them keeps the stored ones.  Zernio then reads spend, clicks, viewable impressions, conversions and conversion value per campaign and day into the ads analytics (`GET /v1/ads/campaigns`, `/v1/ads/tree`, `/v1/ads/performance` with `platform=taboola`).  The first read covers the last 90 days. Later reads, every 6 hours, re-read the last 30 days, because Taboola restates conversions for 30 days.  Taboola counts an event only when its name equals the Event Name of a conversion rule in Realize. Rename events in the forwarding rule when they differ.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_taboola_ads_credentials_request = {"taboolaAccountId":"1234567","clientId":"a1b2c3d4e5f6","clientSecret":"f6e5d4c3b2a1","profileId":"6507a1b2c3d4e5f6a7b8c9d0"}; // \Zernio\Model\ConnectTaboolaAdsCredentialsRequest

try {
    $result = $apiInstance->connectTaboolaAdsCredentials($connect_taboola_ads_credentials_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectTaboolaAdsCredentials: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_taboola_ads_credentials_request** | [**\Zernio\Model\ConnectTaboolaAdsCredentialsRequest**](../Model/ConnectTaboolaAdsCredentialsRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectTaboolaAdsCredentials200Response**](../Model/ConnectTaboolaAdsCredentials200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectTradeDeskAdsCredentials()`

```php
connectTradeDeskAdsCredentials($connect_trade_desk_ads_credentials_request): \Zernio\Model\ConnectTradeDeskAdsCredentials200Response
```

Connect a Trade Desk tracking tag

Connect a Trade Desk advertiser and the tracking tag your conversions count against, for the Real-Time Conversions API. The API takes no secret, so nothing secret is stored: get the Advertiser ID from Advertiser Preferences and ask your Trade Desk representative for a Real-Time Conversion tracking tag.  The Trade Desk does not check either id when it receives events, so a wrong id loses conversions silently: check the tag's conversions in The Trade Desk after the first sends. Connecting the same tag again replaces its advertiser.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_trade_desk_ads_credentials_request = {"advertiserId":"abc1234","trackerId":"xyz7890","profileId":"6507a1b2c3d4e5f6a7b8c9d0"}; // \Zernio\Model\ConnectTradeDeskAdsCredentialsRequest

try {
    $result = $apiInstance->connectTradeDeskAdsCredentials($connect_trade_desk_ads_credentials_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectTradeDeskAdsCredentials: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_trade_desk_ads_credentials_request** | [**\Zernio\Model\ConnectTradeDeskAdsCredentialsRequest**](../Model/ConnectTradeDeskAdsCredentialsRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectTradeDeskAdsCredentials200Response**](../Model/ConnectTradeDeskAdsCredentials200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectTradeDeskAdsPartner()`

```php
connectTradeDeskAdsPartner($connect_trade_desk_ads_partner_request): \Zernio\Model\ConnectTradeDeskAdsPartner200Response
```

Connect a Trade Desk partner for ads management

Connects a Trade Desk partner with an API token for ads management. Sending conversions to a tracking tag is a separate connection: `POST /v1/connect/tradedesk-ads/credentials`.  Connects a Trade Desk partner with an API token. The Trade Desk has no OAuth: your Trade Desk account manager enables API access for your user, who then creates a token in the Partner Portal under Manage API Tokens.  Zernio lists the partner's advertisers with the token before saving anything. Each advertiser becomes an ad account of the connection (`GET /v1/ads/accounts`), and `adAccountIds` keeps only some of them. The token is stored encrypted and never returned.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_trade_desk_ads_partner_request = {"partnerId":"ptn1234","apiToken":"YOUR_TTD_API_TOKEN","profileId":"6507a1b2c3d4e5f6a7b8c9d0"}; // \Zernio\Model\ConnectTradeDeskAdsPartnerRequest

try {
    $result = $apiInstance->connectTradeDeskAdsPartner($connect_trade_desk_ads_partner_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectTradeDeskAdsPartner: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_trade_desk_ads_partner_request** | [**\Zernio\Model\ConnectTradeDeskAdsPartnerRequest**](../Model/ConnectTradeDeskAdsPartnerRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectTradeDeskAdsPartner200Response**](../Model/ConnectTradeDeskAdsPartner200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectWebflowWithSiteToken()`

```php
connectWebflowWithSiteToken($connect_webflow_with_site_token_request): \Zernio\Model\ConnectWebflowWithSiteToken200Response
```

Connect Webflow with a site API token

Connects one Webflow site using a site API token. Zernio checks the token's scopes, reads its site, and stores the token encrypted.  Create the token in the site's Site settings > Apps & integrations > API access, with Sites read-only and CMS read and write access.  ### What it supports  Webflow is a connect-only blog platform: each CMS collection with a rich text field is a blog in the Blogs API (`/v1/accounts/{accountId}/blogs`). It does not support social posts, inbox, analytics or ads.  - Publishing an article needs a site that has been published once. - Reconnecting the same site and profile updates the connection in place.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: connectToken
$config = Zernio\Configuration::getDefaultConfiguration()->setApiKey('X-Connect-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = Zernio\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Connect-Token', 'Bearer');

// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_webflow_with_site_token_request = new \Zernio\Model\ConnectWebflowWithSiteTokenRequest(); // \Zernio\Model\ConnectWebflowWithSiteTokenRequest

try {
    $result = $apiInstance->connectWebflowWithSiteToken($connect_webflow_with_site_token_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectWebflowWithSiteToken: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_webflow_with_site_token_request** | [**\Zernio\Model\ConnectWebflowWithSiteTokenRequest**](../Model/ConnectWebflowWithSiteTokenRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectWebflowWithSiteToken200Response**](../Model/ConnectWebflowWithSiteToken200Response.md)

### Authorization

[connectToken](../../README.md#connectToken), [bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectWechatCredentials()`

```php
connectWechatCredentials($connect_wechat_credentials_request): \Zernio\Model\ConnectWechatCredentials200Response
```

Connect WeChat Official Account

Connect a verified WeChat Official Account (Service Account) with its AppID and AppSecret (Weixin Official Accounts Platform > Settings and Development > Basic Configuration).  Before calling this, add every IP from GET /v1/connect/wechat/ip-whitelist to the account's API IP whitelist on the same page. WeChat refuses calls from any other IP, and this endpoint then returns 400 with code `wechat_ip_not_whitelisted`.  The response carries a Server URL, a Token and an EncodingAESKey. Paste them into Server Configuration on the same page, choose Safe mode for message encryption, and enable the configuration. Until then WeChat delivers nothing to Zernio.  Enabling Server Configuration turns off the auto-replies and menus set in the WeChat dashboard.  Reconnecting the same AppID on the same profile keeps the existing Token and EncodingAESKey, so nothing has to be pasted again. To get your userId for the state parameter, call GET /v1/users which includes a currentUserId field.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_wechat_credentials_request = {"appId":"wx1234567890abcdef","appSecret":"0123456789abcdef0123456789abcdef","state":"6507a1b2c3d4e5f6a7b8c9d0-6507a1b2c3d4e5f6a7b8c9d1","displayName":"Acme China"}; // \Zernio\Model\ConnectWechatCredentialsRequest

try {
    $result = $apiInstance->connectWechatCredentials($connect_wechat_credentials_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectWechatCredentials: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_wechat_credentials_request** | [**\Zernio\Model\ConnectWechatCredentialsRequest**](../Model/ConnectWechatCredentialsRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectWechatCredentials200Response**](../Model/ConnectWechatCredentials200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectWhatsAppCredentials()`

```php
connectWhatsAppCredentials($connect_whats_app_credentials_request): \Zernio\Model\ConnectWhatsAppCredentials200Response
```

Connect WhatsApp via credentials

Connect a WhatsApp Business Account by providing Meta credentials directly. This is the headless alternative to the Embedded Signup browser flow.  ### Getting the credentials  1. Go to Meta Business Suite (business.facebook.com) 2. Create or select a WhatsApp Business Account 3. In Business Settings > System Users, create a System User 4. Assign it the whatsapp_business_management and whatsapp_business_messaging permissions 5. Generate a permanent access token 6. Get the WABA ID from WhatsApp Manager > Account Tools > Phone Numbers 7. Get the Phone Number ID from the same page (click on the number)  ### Warning: webhook delivery moves to Zernio  Zernio requests a callback override for your Meta app's subscription to this WABA. Once it succeeds, events for this WABA go to Zernio immediately and stop reaching that app's previous callback.  Do not unsubscribe your app from the WABA afterward: that also cuts off Zernio's delivery, and recovery requires calling this endpoint again.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_whats_app_credentials_request = {"profileId":"6507a1b2c3d4e5f6a7b8c9d0","accessToken":"EAABsbCS...your-system-user-token","wabaId":"123456789012345","phoneNumberId":"987654321098765","pin":"481902"}; // \Zernio\Model\ConnectWhatsAppCredentialsRequest

try {
    $result = $apiInstance->connectWhatsAppCredentials($connect_whats_app_credentials_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectWhatsAppCredentials: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_whats_app_credentials_request** | [**\Zernio\Model\ConnectWhatsAppCredentialsRequest**](../Model/ConnectWhatsAppCredentialsRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectWhatsAppCredentials200Response**](../Model/ConnectWhatsAppCredentials200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectWhatsAppEmbeddedSignup()`

```php
connectWhatsAppEmbeddedSignup($connect_whats_app_embedded_signup_request, $x_connect_token): \Zernio\Model\ConnectWhatsAppEmbeddedSignup200Response
```

Connect WhatsApp from Embedded Signup

Exchange the authorization code Meta's Embedded Signup popup returned.  This is the call the Zernio-hosted signup page makes after the popup closes (`GET /v1/connect/whatsapp?signup=hosted`). It sends the `wabaId` and `phoneNumberId` Meta reported, so exactly the chosen number is connected. When both are omitted, the first number the token can see is used.  The code never passes through a `redirect_uri`, so `POST /v1/connect/{platform}` cannot accept it.  Authenticates with an API key, or with the connect token the hosted flow issues (`X-Connect-Token` header).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_whats_app_embedded_signup_request = new \Zernio\Model\ConnectWhatsAppEmbeddedSignupRequest(); // \Zernio\Model\ConnectWhatsAppEmbeddedSignupRequest
$x_connect_token = 'x_connect_token_example'; // string | Connect token issued by the hosted signup flow, accepted instead of an API key.

try {
    $result = $apiInstance->connectWhatsAppEmbeddedSignup($connect_whats_app_embedded_signup_request, $x_connect_token);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectWhatsAppEmbeddedSignup: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_whats_app_embedded_signup_request** | [**\Zernio\Model\ConnectWhatsAppEmbeddedSignupRequest**](../Model/ConnectWhatsAppEmbeddedSignupRequest.md)|  | |
| **x_connect_token** | **string**| Connect token issued by the hosted signup flow, accepted instead of an API key. | [optional] |

### Return type

[**\Zernio\Model\ConnectWhatsAppEmbeddedSignup200Response**](../Model/ConnectWhatsAppEmbeddedSignup200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectWhopAdsCredentials()`

```php
connectWhopAdsCredentials($connect_whop_ads_credentials_request): \Zernio\Model\ConnectWhopAdsCredentials200Response
```

Connect a Whop account

Connect a Whop account with an Account API key from the Whop dashboard (Developer > API keys). The key only has to be able to read its own account: Zernio calls `GET /accounts/me` once to learn the account id (`biz_...`) and name, then stores the key.  The connection unlocks the Whop Pixel through the tracking-tags API: the account id is the pixel, so `GET /v1/accounts/{accountId}/tracking-tags` lists it and `POST .../tracking-tags/{biz_...}/install` puts it on a Shopify store or WordPress site. Whop campaigns are not managed through Zernio. One Whop account per profile.  It also counts Whop sales: when the key has the `developer:manage_webhook` permission, Zernio registers its own webhook on the account (`payment.succeeded`, `refund.created`, `refund.updated`) and keeps its signing secret encrypted. Disconnecting removes the webhook.  Payments and refunds are stored as `Purchase` events (source `whop`) and go to the ad platforms once forwarding is turned on (`PATCH /v1/accounts/{accountId}/whop-settings`). A key without the permission still connects, with `salesWebhookRegistered: false`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_whop_ads_credentials_request = {"apiKey":"whop_xxxxxxxxxxxxxxxxxxxx","profileId":"6507a1b2c3d4e5f6a7b8c9d0"}; // \Zernio\Model\ConnectWhopAdsCredentialsRequest

try {
    $result = $apiInstance->connectWhopAdsCredentials($connect_whop_ads_credentials_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectWhopAdsCredentials: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_whop_ads_credentials_request** | [**\Zernio\Model\ConnectWhopAdsCredentialsRequest**](../Model/ConnectWhopAdsCredentialsRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectWhopAdsCredentials200Response**](../Model/ConnectWhopAdsCredentials200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectWordPressWithApplicationPassword()`

```php
connectWordPressWithApplicationPassword($connect_word_press_with_application_password_request): \Zernio\Model\ConnectWordPressWithApplicationPassword200Response
```

Connect self-hosted WordPress with an application password

Connects one self-hosted WordPress site using a WordPress username and application password.  - `siteUrl` must use HTTPS and may include the path where WordPress is installed. - Create an application password in the WordPress user's profile; do not send the user's login password.  Zernio discovers the REST API, verifies the credentials and required post/media/taxonomy capabilities, then stores the password encrypted.  Reconnecting the same site and profile updates the connection in place.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: connectToken
$config = Zernio\Configuration::getDefaultConfiguration()->setApiKey('X-Connect-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = Zernio\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Connect-Token', 'Bearer');

// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$connect_word_press_with_application_password_request = new \Zernio\Model\ConnectWordPressWithApplicationPasswordRequest(); // \Zernio\Model\ConnectWordPressWithApplicationPasswordRequest

try {
    $result = $apiInstance->connectWordPressWithApplicationPassword($connect_word_press_with_application_password_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->connectWordPressWithApplicationPassword: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connect_word_press_with_application_password_request** | [**\Zernio\Model\ConnectWordPressWithApplicationPasswordRequest**](../Model/ConnectWordPressWithApplicationPasswordRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectWordPressWithApplicationPassword200Response**](../Model/ConnectWordPressWithApplicationPassword200Response.md)

### Authorization

[connectToken](../../README.md#connectToken), [bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createConnectCustomDomain()`

```php
createConnectCustomDomain($create_connect_custom_domain_request): \Zernio\Model\CreateConnectCustomDomain201Response
```

Add a custom domain

Adds a subdomain you control. The answer lists the two DNS records to add at your DNS provider: a CNAME that points the subdomain at Zernio and a TXT record that proves it is yours.  Nothing is registered until the TXT record is found; then the certificate is issued and `status` turns `active`, usually within minutes.  Connect links only move to the domain once it is active and `connectEnabled` is true. Requires the workspace settings permission (owner or admin).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_connect_custom_domain_request = new \Zernio\Model\CreateConnectCustomDomainRequest(); // \Zernio\Model\CreateConnectCustomDomainRequest

try {
    $result = $apiInstance->createConnectCustomDomain($create_connect_custom_domain_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->createConnectCustomDomain: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_connect_custom_domain_request** | [**\Zernio\Model\CreateConnectCustomDomainRequest**](../Model/CreateConnectCustomDomainRequest.md)|  | |

### Return type

[**\Zernio\Model\CreateConnectCustomDomain201Response**](../Model/CreateConnectCustomDomain201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createGoogleBusinessLocation()`

```php
createGoogleBusinessLocation($account_id, $create_google_business_location_request, $idempotency_key): \Zernio\Model\CreateGoogleBusinessLocation200Response
```

Create Google Business Profile location

Creates a Google Business Profile listing under the Google account of this Zernio account and attaches it to this account, so verification, details, posts and reviews work on it right away.  Only for an account with no location yet (connected with `allowNoLocation`). If the account already has a location, the request is rejected with 409 and nothing is created.  Search first with `POST /v1/accounts/{accountId}/gmb-locations/search` to avoid duplicating an existing listing, and pick `primaryCategory` from `GET /v1/accounts/{accountId}/gmb-categories`.  Required by Google: `title`, `languageCode` (immutable once set) and `primaryCategory`. At least one of `storefrontAddress` or `serviceArea` is required. When `storefrontAddress` is absent, at least one of `phone` or `websiteUri` is required. Both rules are checked before Google is called and a violation returns 400 naming the field.  Set `validateOnly` to check the request with Google without creating anything: the response carries the would-be `location` and nothing is attached.  A new listing is not on Google Maps until it is verified. `voiceOfMerchantState.hasVoiceOfMerchant` is `false` after creation; start verification with the `gmb-verifications` endpoints. `voiceOfMerchantState` is `null` if Google could not return it, and the listing was still created.  If Google creates the listing but it cannot be attached, the error message names the created `locations/<id>`; attach it with `PUT /v1/accounts/{accountId}/gmb-locations`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$create_google_business_location_request = {"title":"Fontanería Rápida Madrid","languageCode":"es","primaryCategory":"categories/gcid:plumber","serviceArea":{"businessType":"CUSTOMER_LOCATION_ONLY","regionCode":"ES"},"websiteUri":"https://fontaneria-rapida.example"}; // \Zernio\Model\CreateGoogleBusinessLocationRequest
$idempotency_key = 'idempotency_key_example'; // string | Optional client-generated unique key (e.g. a UUID) that makes retries safe.  - Same key + same body: replays the original response. - Same key + different body: 422. - Key still processing: 409.  A request cut off mid-handler (e.g. by a function timeout) can leave its key in progress, answering 409 until the key expires after 24 hours.  On the Ads create, boost and duplicate endpoints, a same-body retry runs again once the cut-off request started more than 15 minutes ago.

try {
    $result = $apiInstance->createGoogleBusinessLocation($account_id, $create_google_business_location_request, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->createGoogleBusinessLocation: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **create_google_business_location_request** | [**\Zernio\Model\CreateGoogleBusinessLocationRequest**](../Model/CreateGoogleBusinessLocationRequest.md)|  | |
| **idempotency_key** | **string**| Optional client-generated unique key (e.g. a UUID) that makes retries safe.  - Same key + same body: replays the original response. - Same key + different body: 422. - Key still processing: 409.  A request cut off mid-handler (e.g. by a function timeout) can leave its key in progress, answering 409 until the key expires after 24 hours.  On the Ads create, boost and duplicate endpoints, a same-body retry runs again once the cut-off request started more than 15 minutes ago. | [optional] |

### Return type

[**\Zernio\Model\CreateGoogleBusinessLocation200Response**](../Model/CreateGoogleBusinessLocation200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createGoogleOrgConnection()`

```php
createGoogleOrgConnection($create_google_org_connection_request): \Zernio\Model\CreateGoogleOrgConnection201Response
```

Start a Google Workspace organization connection

Creates an organization connection for a Google Workspace domain. A super admin then delegates Zernio's client ID with the returned scopes, and you add mailboxes without each user signing in.  ### Flow  1. Add `setup.dnsRecord` (a TXT record) to the domain. It proves the domain's owner set up this connection. 2. A super admin adds `setup.clientId` with `setup.scopes` under domain-wide delegation in the Admin console. 3. Call `POST /v1/org-connections/{orgConnectionId}/verify` with any mailbox in the domain. 4. Add mailboxes with `POST /v1/org-connections/{orgConnectionId}/mailboxes`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_google_org_connection_request = new \Zernio\Model\CreateGoogleOrgConnectionRequest(); // \Zernio\Model\CreateGoogleOrgConnectionRequest

try {
    $result = $apiInstance->createGoogleOrgConnection($create_google_org_connection_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->createGoogleOrgConnection: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_google_org_connection_request** | [**\Zernio\Model\CreateGoogleOrgConnectionRequest**](../Model/CreateGoogleOrgConnectionRequest.md)|  | |

### Return type

[**\Zernio\Model\CreateGoogleOrgConnection201Response**](../Model/CreateGoogleOrgConnection201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createMicrosoftOrgConnection()`

```php
createMicrosoftOrgConnection($create_microsoft_org_connection_request): \Zernio\Model\CreateGoogleOrgConnection201Response
```

Start a Microsoft 365 organization connection

Creates an organization connection for a Microsoft 365 tenant. An administrator opens `setup.adminConsentUrl` and approves Zernio's application permissions once, then you add mailboxes without each user signing in.  After consent Microsoft sends the administrator to `redirectUrl` with `orgConnectionId`, `status` (`active`, `pending` or `denied`) and `tenant`.  Application permissions reach every mailbox in the tenant. Administrators can scope them with an Exchange Online application access policy or RBAC for Applications.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_microsoft_org_connection_request = new \Zernio\Model\CreateMicrosoftOrgConnectionRequest(); // \Zernio\Model\CreateMicrosoftOrgConnectionRequest

try {
    $result = $apiInstance->createMicrosoftOrgConnection($create_microsoft_org_connection_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->createMicrosoftOrgConnection: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_microsoft_org_connection_request** | [**\Zernio\Model\CreateMicrosoftOrgConnectionRequest**](../Model/CreateMicrosoftOrgConnectionRequest.md)|  | |

### Return type

[**\Zernio\Model\CreateGoogleOrgConnection201Response**](../Model/CreateGoogleOrgConnection201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createOAuthApp()`

```php
createOAuthApp($create_o_auth_app_request): \Zernio\Model\CreateOAuthApp201Response
```

Add an OAuth app

Saves your app's client ID and secret for a platform.  The keys are checked with the platform first:  - Keys it rejects return 400 OAUTH_APP_KEYS_REJECTED and are not saved. - Keys it could not check are saved with status `unchecked`.  Allow the returned `redirectUri` in your app's settings on the platform before connecting.  Only the account owner or a full-access team member can add apps, and not with a profile-scoped API key.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_o_auth_app_request = {"platform":"youtube","label":"Acme","clientId":"1234567890-abc.apps.googleusercontent.com","clientSecret":"GOCSPX-xxxxxxxx"}; // \Zernio\Model\CreateOAuthAppRequest

try {
    $result = $apiInstance->createOAuthApp($create_o_auth_app_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->createOAuthApp: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_o_auth_app_request** | [**\Zernio\Model\CreateOAuthAppRequest**](../Model/CreateOAuthAppRequest.md)|  | |

### Return type

[**\Zernio\Model\CreateOAuthApp201Response**](../Model/CreateOAuthApp201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createPinterestBoard()`

```php
createPinterestBoard($account_id, $create_pinterest_board_request): \Zernio\Model\CreatePinterestBoard201Response
```

Create Pinterest board

Creates a new board on the connected Pinterest account. The returned board ID can be used immediately as `platformSpecificData.boardId` when creating a Pinterest post.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$create_pinterest_board_request = {"name":"Summer Recipes","description":"My favorite summer recipes","privacy":"PUBLIC"}; // \Zernio\Model\CreatePinterestBoardRequest

try {
    $result = $apiInstance->createPinterestBoard($account_id, $create_pinterest_board_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->createPinterestBoard: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **create_pinterest_board_request** | [**\Zernio\Model\CreatePinterestBoardRequest**](../Model/CreatePinterestBoardRequest.md)|  | |

### Return type

[**\Zernio\Model\CreatePinterestBoard201Response**](../Model/CreatePinterestBoard201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createPlatformInvite()`

```php
createPlatformInvite($create_platform_invite_request): \Zernio\Model\CreatePlatformInvite200Response
```

Create a connect link

Create a single-use link that lets someone else connect their account to one of your profiles, without a Zernio login.  For Instagram, choose how they sign in with loginMethod. With facebook_login they sign in with Facebook and pick the Page linked to their Instagram account.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_platform_invite_request = {"profileId":"64f0a1b2c3d4e5f6a7b8c9d0","platform":"instagram","loginMethod":"facebook_login","expiresInDays":14}; // \Zernio\Model\CreatePlatformInviteRequest

try {
    $result = $apiInstance->createPlatformInvite($create_platform_invite_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->createPlatformInvite: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_platform_invite_request** | [**\Zernio\Model\CreatePlatformInviteRequest**](../Model/CreatePlatformInviteRequest.md)|  | |

### Return type

[**\Zernio\Model\CreatePlatformInvite200Response**](../Model/CreatePlatformInvite200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createYoutubePlaylist()`

```php
createYoutubePlaylist($account_id, $create_youtube_playlist_request): \Zernio\Model\CreateYoutubePlaylist201Response
```

Create YouTube playlist

Creates an empty playlist on the connected YouTube channel. Requires a title; privacy defaults to private.  Returns the same playlist shape as the list endpoint. Pass the returned playlist.id as platformSpecificData.playlistId when publishing a video. Does not change the account's default playlist.  ### Requirements and cost  - Requires the youtube or youtube.force-ssl OAuth scope. - Costs 50 YouTube quota units.  ### Retries  This operation is not idempotent and is not automatically retried. Repeating a request can create another playlist, including after a timeout. List playlists before retrying an ambiguous failure.  ### Official series  Official series settings are not exposed by YouTube's public API and must be enabled manually in YouTube's desktop playlist settings.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$create_youtube_playlist_request = {"title":"Tutorials","description":"Step-by-step video tutorials","privacy":"private"}; // \Zernio\Model\CreateYoutubePlaylistRequest

try {
    $result = $apiInstance->createYoutubePlaylist($account_id, $create_youtube_playlist_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->createYoutubePlaylist: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **create_youtube_playlist_request** | [**\Zernio\Model\CreateYoutubePlaylistRequest**](../Model/CreateYoutubePlaylistRequest.md)|  | |

### Return type

[**\Zernio\Model\CreateYoutubePlaylist201Response**](../Model/CreateYoutubePlaylist201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteConnectCustomDomain()`

```php
deleteConnectCustomDomain($domain_id)
```

Remove a custom domain

Removes the domain and its certificate. New connect links open on zernio.com again and links already sent on the domain stop working; you can then delete both DNS records. Requires the workspace settings permission (owner or admin).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$domain_id = 'domain_id_example'; // string | The custom domain's id.

try {
    $apiInstance->deleteConnectCustomDomain($domain_id);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->deleteConnectCustomDomain: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **domain_id** | **string**| The custom domain&#39;s id. | |

### Return type

void (empty response body)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteOAuthApp()`

```php
deleteOAuthApp($app_id, $confirm): \Zernio\Model\DeleteOAuthApp200Response
```

Remove an OAuth app

Removes the app. Accounts connected through it can no longer refresh their tokens, so when any are connected the call returns 409 OAUTH_APP_IN_USE with `details.accountCount` unless `confirm=true` is passed. With confirm, those accounts are marked as needing reconnection and each fires `account.disconnected`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$app_id = 'app_id_example'; // string
$confirm = false; // bool

try {
    $result = $apiInstance->deleteOAuthApp($app_id, $confirm);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->deleteOAuthApp: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **app_id** | **string**|  | |
| **confirm** | **bool**|  | [optional] [default to false] |

### Return type

[**\Zernio\Model\DeleteOAuthApp200Response**](../Model/DeleteOAuthApp200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteOrgConnection()`

```php
deleteOrgConnection($org_connection_id): \Zernio\Model\DeleteOrgConnection200Response
```

Delete an organization connection

Deletes the connection. Mailboxes added from it stay on the profile and answer `401` `reconnect_required` until you disconnect them or connect them another way.  `mailboxAccountIds` lists them.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$org_connection_id = 'org_connection_id_example'; // string

try {
    $result = $apiInstance->deleteOrgConnection($org_connection_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->deleteOrgConnection: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **org_connection_id** | **string**|  | |

### Return type

[**\Zernio\Model\DeleteOrgConnection200Response**](../Model/DeleteOrgConnection200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAmazonAdsConnectUrl()`

```php
getAmazonAdsConnectUrl($profile_id, $redirect_url, $reconnect_account_id, $region): \Zernio\Model\GetAmazonAdsConnectUrl200Response
```

Get Amazon Ads OAuth connect URL

Starts Login with Amazon for Amazon Ads (scope `advertising::campaign_management`). The Amazon login becomes an account with platform `amazonads`.  Every seller and vendor advertiser profile it reaches, in the NA, EU and FE regions, is an ad account (`GET /v1/ads/accounts`) and a conversions destination (`GET /v1/ads/conversions/destinations`).  Pass `region` so the user signs in on their own region's Amazon consent page; the connection still reaches the profiles of every region.  Errors on the redirect: `amazonads_no_profiles` (the login reaches no advertiser), `amazonads_no_refresh_token`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: connectToken
$config = Zernio\Configuration::getDefaultConfiguration()->setApiKey('X-Connect-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = Zernio\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Connect-Token', 'Bearer');

// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string | Your Zernio profile ID (get from /v1/profiles).
$redirect_url = 'redirect_url_example'; // string | Custom redirect after connection. Must be an absolute http(s) URL or custom app scheme.
$reconnect_account_id = 'reconnect_account_id_example'; // string | Zernio account ID of the Amazon Ads account being reconnected.
$region = 'NA'; // string | Amazon region whose consent page the user signs in on: NA (amazon.com), EU (Europe, Middle East, India) or FE (Japan, Australia, Singapore).

try {
    $result = $apiInstance->getAmazonAdsConnectUrl($profile_id, $redirect_url, $reconnect_account_id, $region);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getAmazonAdsConnectUrl: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**| Your Zernio profile ID (get from /v1/profiles). | |
| **redirect_url** | **string**| Custom redirect after connection. Must be an absolute http(s) URL or custom app scheme. | [optional] |
| **reconnect_account_id** | **string**| Zernio account ID of the Amazon Ads account being reconnected. | [optional] |
| **region** | **string**| Amazon region whose consent page the user signs in on: NA (amazon.com), EU (Europe, Middle East, India) or FE (Japan, Australia, Singapore). | [optional] [default to &#39;NA&#39;] |

### Return type

[**\Zernio\Model\GetAmazonAdsConnectUrl200Response**](../Model/GetAmazonAdsConnectUrl200Response.md)

### Authorization

[connectToken](../../README.md#connectToken), [bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getCampaignManagerConnectUrl()`

```php
getCampaignManagerConnectUrl($profile_id, $redirect_url, $reconnect_account_id): \Zernio\Model\GetGoogleAnalyticsConnectUrl200Response
```

Get Campaign Manager 360 OAuth connect URL

Starts Google OAuth for Campaign Manager 360 (Floodlight). Each connected CM360 user profile becomes an account with platform `campaignmanager360`; it receives the conversions you forward to its Floodlight activities and does not post.  Requested scopes:  - `https://www.googleapis.com/auth/datamanager`: conversions go through Google's Data Manager API. - `https://www.googleapis.com/auth/dfatrafficking`: only to list advertisers and Floodlight activities; Campaign Manager has no read-only trafficking scope. - `https://www.googleapis.com/auth/dfareporting`: to read the standard and Floodlight reports. Accounts connected before Campaign Manager 360 reports launched lack it and must reconnect once to read reports. `metadata.campaignmanager360.reportsEnabled` says whether an account has it.  ### Flow  Redirect the user to `authUrl`.  - **One CM360 user profile:** Zernio connects it and redirects to `redirect_url` (or the dashboard) with `connected=campaignmanager360`, `profileId`, `accountId` and `username`. - **Several:** the user first picks one on a Zernio-hosted page, which then redirects the same way.  Then list the Floodlight activities with `GET /v1/ads/conversions/destinations?accountId=...`.  ### Your own picker  Add `headless=true` to `redirect_url`. Zernio then redirects there with `step=select_profile`, `profileId`, `platform=campaignmanager360` and a `pendingDataToken` for `GET /v1/connect/campaignmanager360/profiles` and `POST /v1/connect/campaignmanager360/select-profile`.  ### Errors  On failure the redirect carries `error`, `platform=campaignmanager360` and `error_message`. Errors include:  - `campaignmanager360_scope_missing`: the user unticked the conversions or the Floodlight permission. - `campaignmanager360_no_profiles`: the Google account has no Campaign Manager 360 user profile. - `campaignmanager360_no_refresh_token`: Google returned no refresh token; connect again.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: connectToken
$config = Zernio\Configuration::getDefaultConfiguration()->setApiKey('X-Connect-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = Zernio\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Connect-Token', 'Bearer');

// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string | Your Zernio profile ID (get from /v1/profiles).
$redirect_url = 'redirect_url_example'; // string | Custom redirect after connection. Must be an absolute http(s) URL or custom app scheme such as `myapp://callback`; relative and unsafe URLs return 400.
$reconnect_account_id = 'reconnect_account_id_example'; // string | Zernio account ID of the Campaign Manager 360 account being reconnected. Picking a different CM360 profile then fails instead of adding a second account.

try {
    $result = $apiInstance->getCampaignManagerConnectUrl($profile_id, $redirect_url, $reconnect_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getCampaignManagerConnectUrl: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**| Your Zernio profile ID (get from /v1/profiles). | |
| **redirect_url** | **string**| Custom redirect after connection. Must be an absolute http(s) URL or custom app scheme such as &#x60;myapp://callback&#x60;; relative and unsafe URLs return 400. | [optional] |
| **reconnect_account_id** | **string**| Zernio account ID of the Campaign Manager 360 account being reconnected. Picking a different CM360 profile then fails instead of adding a second account. | [optional] |

### Return type

[**\Zernio\Model\GetGoogleAnalyticsConnectUrl200Response**](../Model/GetGoogleAnalyticsConnectUrl200Response.md)

### Authorization

[connectToken](../../README.md#connectToken), [bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getConnectCustomDomain()`

```php
getConnectCustomDomain($domain_id): \Zernio\Model\CreateConnectCustomDomain201Response
```

Get a custom domain

The custom domain with its status and DNS records.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$domain_id = 'domain_id_example'; // string | The custom domain's id.

try {
    $result = $apiInstance->getConnectCustomDomain($domain_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getConnectCustomDomain: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **domain_id** | **string**| The custom domain&#39;s id. | |

### Return type

[**\Zernio\Model\CreateConnectCustomDomain201Response**](../Model/CreateConnectCustomDomain201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getConnectHandoff()`

```php
getConnectHandoff($handoff_id): \Zernio\Model\ConnectHandoff
```

Get a phone handoff

Shows where a connect started with `handoff=true` on `GET /v1/connect/{platform}` stands.  ### States  - `waiting`: until the QR code is scanned - `opened`: the phone opened it - `connected`: with the new accounts - `failed`: with the error the flow ended on (the same `error` codes as the redirect flow) - `expired`: nobody opened the QR code within its 30 minutes  ### Polling  Poll it every 2 to 5 seconds while your QR code is shown, and stop once it is `connected`, `failed` or `expired`.  It is readable for 60 minutes after it was created, then 404. A handoff created by another workspace is also 404.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$handoff_id = 'handoff_id_example'; // string | `handoff.id` from the connect response.

try {
    $result = $apiInstance->getConnectHandoff($handoff_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getConnectHandoff: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **handoff_id** | **string**| &#x60;handoff.id&#x60; from the connect response. | |

### Return type

[**\Zernio\Model\ConnectHandoff**](../Model/ConnectHandoff.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getConnectUrl()`

```php
getConnectUrl($platform, $profile_id, $reconnect_account_id, $oauth_app_id, $purpose, $expected_platform_user_id, $expected_username, $expected_phone_number, $force_reauth, $allow_no_location, $redirect_url, $scopes, $login_hint, $headless, $login_method, $onboarding, $signup, $brand_name, $primary_color, $welcome, $welcome_theme, $logo_url, $language, $handoff): \Zernio\Model\GetConnectUrl200Response
```

Get OAuth connect URL

Initiate an OAuth connection flow. Returns an authUrl to redirect the user to.  **X on prepaid-balance billing:** connecting is free, but every X post is paid from the balance ($0.015, or $0.20 with a link). At a $0 balance, POST /v1/posts to X returns 402 `insufficient_balance` (or waits for funds when scheduled), so fund the balance before the first post.  ### Modes  - Standard flow: Zernio hosts the selection UI, then redirects to your redirect_url. - Headless mode (headless=true): user is redirected to your redirect_url with OAuth data for custom UI. Use the platform-specific selection endpoints to complete.  ### Several accounts per platform  A profile can hold several accounts of the same platform. Connecting a different account adds it as a new account, and reconnecting the SAME account keeps it and all of its history.  Ads connections stay one per profile.  On a legacy plan limited to N profiles, a new account is refused with 403 `platform_account_limit` once N accounts of its platform are connected.  ### TikTok  Every connection now goes through the TikTok for Business app.  An authorization that leaves out a permission the connected account needs changes nothing at all and comes back as `missing_tiktok_permissions`. Connect again and accept every permission on TikTok's screen.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$platform = 'platform_example'; // string | Social media platform to connect. `snapchat` is a closed beta with no public release date: it returns 403 `PLATFORM_BETA_RESTRICTED` until the account is approved.
$profile_id = 'profile_id_example'; // string | Your Zernio profile ID (get from /v1/profiles). For WhatsApp, a Zernio-provisioned number can only be connected on the profile it was provisioned to; connecting from any other profile is rejected with a 409.
$reconnect_account_id = 'reconnect_account_id_example'; // string | Refresh this existing account: a Zernio account id of the same platform on this profile (otherwise 400).  The OAuth callback and the selection endpoints (select-page, select-organization, select-board, select-location, Instagram and Snapchat selection) refuse with `reconnect_account_mismatch` a login that would write to a different account of the platform on this profile instead of this one.  In headless mode the marker travels in the redirect_url we hand you, so pass that URL back unchanged to the selection endpoint. On X it counts toward the OAuth state limit described under redirect_url.
$oauth_app_id = 'oauth_app_id_example'; // string | Connect through one of your own OAuth apps (see /v1/connect/oauth-apps), so the consent screen shows your app and the platform's limits are your app's. Without it the connect runs on Zernio's app, whatever apps the workspace has saved.  - Only platforms listed in `platforms` of GET /v1/connect/oauth-apps accept an app. Any other returns 400, and so do ads connects (`adsConnect=true` in the redirect URL). - Connects that end on a destination picker also return 400, except Facebook Pages, Google Business locations, Pinterest boards and Snapchat public profiles (Instagram through Facebook Login, for example). - A LinkedIn connect through an app saves the member's own profile: organization pages, and mention lookups, stay on Zernio's app. - The connect requests the app's `scopeAreas`. `scopes` may narrow them but not add an area the app does not enable (400). - If the user does not grant every requested area, the account still connects and the redirect carries `missing_permissions=<areas>` (the headless POST returns `missingPermissions`). - A Microsoft login that connected with `email` or `calendar` but has no Exchange Online mailbox still connects (files work), and the redirect carries `mailboxNotice=mailbox_not_available`. Mail and calendar requests then answer 412 `mailbox_not_available`. - If the platform refuses a permission your app is not approved for, the redirect carries `error=oauth_app_scope_not_allowed`.  The account remembers the app, and token refresh, publishing and inbox run on it. Reconnecting through another app, or without one, moves the account to that app.
$purpose = 'purpose_example'; // string | Connect the account for notifications only. Slack and Telegram only: `GET /v1/connect/{platform}` returns 400 for any other platform, and other platforms' own connect endpoints ignore it.  The account is free, receives Zernio notifications, and cannot publish. To publish with it, connect it again without `purpose`. Refused with 400 when the channel or chat is already connected for publishing: connect a separate one for notifications.
$expected_platform_user_id = 'expected_platform_user_id_example'; // string | Only connect if the login lands on this platform account. Any other account ends the flow with `error=account_mismatch` (a 409 `account_mismatch` on POST /v1/connect/instagram/select-account) and nothing is written.  Compared with every id the platform reports for the authorized account:  - Any platform: the `platformUserId` of a Zernio account on this platform. - Instagram: either the app-scoped id or the professional account id (`metadata.instagramScopedId`, the `17841...` id that Facebook Login accounts hold as platformUserId). - TikTok: open_ids are app-scoped, so an id from your own TikTok app never matches. Use expectedUsername there.  Honoured by the OAuth callback (every platform that connects without a selection step, Instagram Login included) and by the Instagram selection step. On the other selection endpoints you choose the destination yourself.  In headless mode the marker travels in the redirect_url we hand you, so pass that URL back unchanged. On X it counts toward the OAuth state limit described under redirect_url.
$expected_username = 'expected_username_example'; // string | Only connect if the authorized account's handle is this one (case-insensitive, a leading @ is ignored). Otherwise the flow ends with `error=account_mismatch` and `error_message` naming the handle that was authorized, and nothing is written.  Same coverage and transport as expectedPlatformUserId; when both are sent, both must match. Use this on a first connection, where you hold the handle the user typed but no Zernio id yet.
$expected_phone_number = 'expected_phone_number_example'; // string | WhatsApp with `signup=hosted` only; ignored on other flows. The number (E.164) the user must connect. If they pick a different number in Meta's popup, the hosted page ends with a 409 `NUMBER_MISMATCH` naming the number they picked, and nothing is saved.  The full international number is compared, country code included. A number that differs only in its country code, or shares only its last digits, is a mismatch.  The only spellings treated as the same number are national re-spellings of one line, such as a Brazilian mobile with or without its ninth digit, or a Mexican mobile with or without the `1` after `+52`.  The pin is held server-side on the connect token, not in the hosted page URL, so removing it from the URL does not lift it.  It is also enforced on late completions: when the browser closes before the signup finishes, Zernio only connects the number in the background if it matches.  Use it to reconnect a known number safely. For a number bought from Zernio, the hosted page already expects that number and this value is ignored.
$force_reauth = false; // bool | Instagram Login only (the default loginMethod); ignored elsewhere. Makes Instagram show its login page and ask for the credentials of the account to connect, even when another Instagram account is logged in on the device or app. Also hides the Facebook login option on that page.  Use it when the person connecting manages several Instagram accounts on one phone: otherwise Instagram logs in, and converts to a professional account, whichever account is active, before any consent screen. Pair it with expectedUsername to also refuse a wrong account at the end.
$allow_no_location = false; // bool | Google Business only (`platform=googlebusiness`); any other platform answers 400. Lets a Google account with no Business Profile location finish the connect instead of ending with `error=no_google_locations`.  The selection step (`step=select_location`, or the hosted page) then lists no locations. Call `POST /v1/connect/googlebusiness/select-location` without `locationId` or `locations` to connect the account with no location (`needsLocation: true`).  Without it, a sign-in that lists no location still ends with `no_google_locations`. The marker travels in the redirect_url we hand you, so pass that URL back unchanged in headless mode.
$redirect_url = 'redirect_url_example'; // string | Your custom redirect URL after the connection completes. It MUST be an absolute http(s) URL or a custom app scheme for mobile deeplinks (e.g. myapp://callback). A relative path is rejected with 400 `INVALID_REDIRECT_URL`.  Redirects go straight to your `redirect_url` (both `http(s)` URLs and custom app schemes like `myapp://callback`) with the parameters below appended.  **X (twitter) length limit:** X caps the OAuth `state` at 500 characters and `redirect_url` travels directly inside it. Its URL-encoded form must be at most 258 characters for API callers, 310 for dashboard sessions.  In headless mode the appended `headless=true` counts toward that limit. A longer URL is rejected with 400 `INVALID_REDIRECT_URL`, naming how much to trim.  **Success params** are appended with the URL API, so an existing query string is preserved:  - Standard mode: connected={platform}&profileId=X&accountId=Y&username=Z. - X on prepaid-balance billing at a $0 balance: `billingNotice=x_balance_required` is added. The account is connected, but X posts wait or are refused (402 `insufficient_balance`) until the balance is funded. - The login landed on an account the profile already had connected, on a connect that named none (no `reconnectAccountId`, `expectedUsername` or `expectedPlatformUserId`): `accountNotice=already_connected` is added. No new account was added: `accountId` is that account, with its connection refreshed. - Platforms sign in whoever is logged in on the device, so to connect a different account the user logs out of the platform first, or uses a private window. On Instagram Login, `forceReauth=true` asks for the credentials of the account to connect instead. - Headless mode: OAuth data params for platforms requiring selection (e.g. LinkedIn orgs, Facebook pages). If no selection is needed, the account is created directly and the redirect includes accountId.  **Failure params:** the browser goes to the same redirect_url with `error` and `platform` appended (always present). `error_message`, `is_user_fixable`, `reason`, `dashboard_url`, `missing_scopes`, `error_reason` and the `platform_error*` params are conditional: treat them as optional.  An error Instagram shows on its own page never reaches redirect_url, for example when the user cancels the switch to a professional account. If no redirect arrives in time, offer a retry with a new connect URL.  Your own query params are kept on every redirect, but ours overwrite one of yours with the same name. On an error redirect we remove the internal `headless`, `adsConnect`, `adsScope`, `reconnectAccountId`, `expectedPlatformUserId` and `expectedUsername` markers added during the flow.  **Correlation** params appear on every redirect from an OAuth callback (success and failure) and on the `redirect_url` returned by the selection endpoints such as POST /v1/connect/facebook/select-page:  - `request_id`: the id we log that request under. Quote it when reporting a problem. - `stage`: where the flow ended. `authorize` = the platform's consent dialog returned an error or denial instead of a code. `callback` = we processed the returned code (success, a selection step, or a failure). - `stage` = `select_page`: the destination-selection endpoint (page, account, organization, board, location, profile or phone number) completed it.  **Error details:**  - `oauth_denied`: carries `error_message` and, when the platform sent them, its own `platform_error` (e.g. `access_denied`), `platform_error_reason` (e.g. `user_denied`) and `platform_error_description` (truncated to 500 characters). `is_user_fixable=true` when the platform reported that the user cancelled or declined. - `no_facebook_pages`: comes with `is_user_fixable=true`, an `error_message` telling the user to click \"Edit previous settings\" in Meta's dialog and tick the Page (or create one), and `error_reason` when Meta's token debug answered (values below). - `code_already_redeemed`: an earlier request already processed this authorization code and its result could not be replayed (a repeat from the same client gets that result instead). Not a failure: check GET /v1/accounts or wait for the `account.connected` webhook. - `missing_google_permissions` (YouTube, Google Business and Google Ads): the user unchecked permissions on Google's consent screen. Always with `is_user_fixable=true`. When Google reported granted scopes, `missing_scopes` lists the requested scopes not granted (comma-separated). Ask the user to connect again keeping every permission checked. - `no_youtube_channel`: Google authorized the account but it has no YouTube channel we can connect. Always with `is_user_fixable=true` and an `error_message`. - `account_suspended`: the account owner is on a hold, so no account can be connected until it is lifted. Connecting again does not help. - `platform_account_limit`: a legacy plan limited to N profiles already has N accounts of this platform connected. - `oauth_app_unavailable`: the connect named one of your own OAuth apps (`oauthAppId`) that can no longer be used. Comes with `is_user_fixable=true` and an `error_message`. - `oauth_app_scope_not_allowed`: the platform refused a requested scope for your own OAuth app (`invalid_scope`). Ask for fewer scopes or get the app approved for them.  Usual causes of `no_youtube_channel`: the user picked their personal Google identity instead of the Brand Account in Google's account chooser, they only have YouTube Studio access (not Brand Account owner or manager), or the account has no channel yet.  `error_reason` values for `no_facebook_pages`:  - `pages_permission_declined`: the user declined the pages_show_list permission. - `no_pages_granted`: the permission was granted with no Page ticked. Meta reports a user who manages no Page the same way, so this covers both. - `granted_pages_not_listed`: Pages were ticked but Meta listed none the user can manage, and a direct read of each ticked Page returned no access token.  **Headless `userProfile`:** on headless Facebook success (`step=select_page`) and headless Instagram `facebook_login` success (`step=select_account`), `userProfile` is JSON percent-encoded once before being set as a query param, so it is encoded twice on the wire.  After your framework decodes the query string once, run one more decodeURIComponent (or equivalent), then JSON.parse it. `tempToken` and `connect_token` are plain values.  **Error values.** This list is NOT exhaustive and new values may be added at any time: treat an unrecognized value as a generic failure rather than matching exhaustively. Existing values are not renamed or removed without notice.  - OAuth and callback: `oauth_denied`, `invalid_callback`, `invalid_state`, `unsupported_platform`, `connection_failed`, `internal_error`, `token_exchange_failed`, `byok_config_error`, `personal_account_not_supported`, `missing_google_permissions`, `missing_tiktok_permissions`, `platform_requires_destination`, `reconnect_account_mismatch`, `account_mismatch`, `instagram_login_method_mismatch`, `invalid_request`, `code_already_redeemed`, `oauth_app_unavailable`, `oauth_app_scope_not_allowed`. - Access and limits: `profile_not_found`, `invalid_profile_id`, `access_denied`, `account_suspended`, `account_limit_exceeded`, `platform_account_limit`, `profile_limit_exceeded`, `payment_required`. - Destination selection: `no_facebook_pages`, `facebook_pages_error`, `no_google_locations`, `google_locations_error`, `google_permission_denied`, `no_snapchat_public_profiles`, `snapchat_profiles_error`, `no_youtube_channel`, `discord_no_guild`, `slack_no_team`. - WhatsApp: `whatsapp_error`, `one_whatsapp_per_profile`, `whatsapp_number_already_connected`, `whatsapp_number_pinned_to_profile`, `whatsapp_coexistence_not_registered`, `connection_cancelled`. - Google Ads (platform=googleads): `google_ads_auth_failed`, `google_ads_invalid_state`, `google_ads_access_denied`, `google_ads_config_error`, `google_ads_token_failed`, `google_ads_quota_exhausted`, `google_ads_no_ad_accounts`, `google_ads_callback_error`. - TikTok Ads (platform=tiktokads): `tiktok_ads_auth_failed`, `tiktok_ads_invalid_state`, `tiktok_ads_access_denied`, `tiktok_ads_config_error`, `tiktok_ads_token_failed`, `tiktok_ads_account_not_found`, `tiktok_ads_callback_error`. - X Ads (platform=xads): `x_ads_denied`, `x_ads_auth_failed`, `x_ads_config_error`, `x_ads_account_not_found`, `x_ads_state_error`, `x_ads_token_failed`, `x_ads_token_missing`, `x_ads_callback_error`. - Reddit Ads (platform=redditads): `reddit_ads_auth_failed`, `reddit_ads_invalid_state`, `reddit_ads_access_denied`, `reddit_ads_scope_not_granted`, `reddit_ads_no_ad_accounts`, `reddit_ads_callback_error`. - Microsoft Ads (platform=microsoftads): `microsoft_ads_auth_failed`, `microsoft_ads_invalid_state`, `microsoft_ads_access_denied`, `microsoft_ads_scope_not_granted`, `microsoft_ads_unknown_user`, `microsoft_ads_no_ad_accounts`, `microsoft_ads_callback_error`. - Snapchat Ads (platform=snapchatads): `snapchat_ads_auth_failed`, `snapchat_ads_invalid_state`, `snapchat_ads_access_denied`, `snapchat_ads_no_ad_accounts`, `snapchat_ads_callback_error`. - Shopify (platform=shopify): `shopify_auth_failed`, `shopify_config_error`, `shopify_invalid_state`, `shopify_invalid_hmac`, `shopify_invalid_shop`, `shopify_missing_scopes`, `shopify_callback_error`.  Notes:  1. On this endpoint every upstream OAuth error collapses into `oauth_denied`, with the provider's values in the `platform_error*` params. The dedicated ads flows differ: they use their own denial slugs, and `google_ads_auth_failed` and `tiktok_ads_auth_failed` may carry the provider's raw error string in `error_message`. 2. On the tiktok and twitter ads flows `platform` carries the ads platform id (`tiktokads`, `xads`), not the value in the request path. The googleads, redditads, microsoftads, snapchatads and shopify flows report `googleads`, `redditads`, `microsoftads`, `snapchatads` and `shopify`. 3. `missing_tiktok_permissions`: the TikTok authorization left out a permission the already-connected account needs, so nothing changed and it keeps working as before. User-fixable: connect again and accept every permission on TikTok's screen. 4. `instagram_login_method_mismatch`: an Instagram Login authorization landed on a profile whose Instagram account is connected through Facebook Login, so nothing changed. To refresh it, connect again with `loginMethod=facebook_login`. To move it to Instagram Login, disconnect it first.
$scopes = posting,analytics; // string | Comma-separated permission areas to request instead of the platform's full permission set.  **Values:** `read` (the read-only preset, below), or `posting`, `analytics`, `comments`, `messaging`, `comments_read`, `messaging_read`, `ads`, `ads_read`; on google and microsoft, `email`, `calendar`, `files`, `contacts`, `directory`; on microsoft only, `shared_mailboxes`. `directory` adds people search (Google: `directory.readonly` and `contacts.other.readonly`; Microsoft: `People.Read` and `User.ReadBasic.All`).  `shared_mailboxes` (Microsoft only) adds `Mail.ReadWrite.Shared` and `Mail.Send.Shared`, so the account can add shared mailboxes it has access to with `POST /v1/email/shared-mailboxes`. Pass it next to `email`. To add it to a connected account, reconnect with `scopes=email,shared_mailboxes`.  **Default:** omit it (what the dashboard does) to request everything the platform supports. Google and microsoft REQUIRE it (400 `INVALID_FIELD_VALUE` when absent) because their consent screens are reviewed per area.  When present, the consent dialog asks only for the scopes behind those areas, plus the scopes every connection needs (identity, token refresh, listing the pages, organizations or channels the user picks from).  - Scopes never asked for are absent from the account's `permissions`. The account keeps the requested areas in `scopeAreas`. - The health endpoints judge the account against those areas: an area never asked for reads `not_requested` and does not make it unhealthy, so an `analytics`-only account reports `canPost: false` with `status: healthy`. - A `posting`-only account cannot read analytics or the inbox until reconnected with more areas. - First comments need `comments`: a `posting`-only account publishes the post and skips the first comment. - Scopes in none of the areas (X likes, bookmarks and follows, Pinterest ads-only extras) are requested only when the parameter is omitted.  **Supported on** facebook, instagram (both login methods), linkedin, twitter, tiktok, youtube, threads, reddit, pinterest, googlebusiness and slack (via `GET /v1/connect/slack`).  **Rejected** with 400 `INVALID_FIELD_VALUE` (`param: scopes`) on bluesky, telegram, discord, snapchat and whatsapp (their dialog cannot be reduced), and for an empty list or an unknown area. Bluesky, Discord and Snapchat still take `read`, `comments_read` and `messaging_read` (see Read-only accounts); Telegram and WhatsApp have no read-only option yet.  **Read-only accounts.** `scopes=read` connects the account read-only. It expands to `analytics,comments_read,messaging_read`.  - `comments_read` and `messaging_read` can also be listed on their own, e.g. `scopes=posting,comments_read`. - A read area asks the platform for the same scopes as its write area where the platform cannot separate read from write (Meta comments and inbox, X, TikTok, Reddit, YouTube). Zernio refuses the writes itself. - Platforms whose dialog cannot be reduced (e.g. discord) show the full consent and store the account read-only. - Analytics, comments and the inbox read as usual. - Publishing (`POST /v1/posts`, `PUT /v1/posts/{postId}`, retry), comment writes (reply, edit, delete, hide, like, pin, private reply) and messages (send, start a conversation) answer 403 `account_read_only` (`permission_error`). - `details.requiredScope` names the missing area: `posting`, `comments` or `messaging`. With `posting,comments_read`, only comment writes get this 403. - Posts already scheduled on the account fail with \"This account was connected read-only. Reconnect it with Posting to publish, then reschedule the post.\" - To give it write access, reconnect it (`reconnectAccountId`) without `scopes` for full access, or with the area it needs. - Rejected with 400 `INVALID_FIELD_VALUE` on google and microsoft: pass their mailbox areas instead. - Accounts connected without `scopes`, or with a list that has no read area (e.g. `scopes=analytics`), keep every write.  What each area asks for, per platform (Google scopes shortened to their last path segment):  | Platform | `posting` | `analytics` | `comments` | `messaging` | `ads` | Always requested | |---|---|---|---|---|---|---| | facebook | `pages_manage_posts`, `pages_manage_metadata` | `read_insights`, `pages_read_user_content` | `pages_manage_engagement`, `pages_read_user_content`, `pages_manage_metadata` | `pages_messaging`, `pages_manage_metadata` | `ads_management`, `ads_read`, `leads_retrieval`, `pages_manage_ads`, `instagram_basic`, `business_management`, `pages_manage_metadata` | `pages_show_list`, `pages_read_engagement` | | instagram (Instagram Login) | `instagram_business_content_publish` | `instagram_business_manage_insights` | `instagram_business_manage_comments` | `instagram_business_manage_messages` | none | `instagram_business_basic` | | instagram (`loginMethod=facebook_login`) | `instagram_content_publish` | `instagram_manage_insights` | `instagram_manage_comments` | `instagram_manage_messages` | `ads_management`, `ads_read`, `leads_retrieval`, `pages_manage_ads` | `instagram_basic`, `pages_show_list`, `pages_read_engagement`, `business_management`, `pages_messaging`, `pages_manage_metadata` | | linkedin | `w_member_social`, `w_organization_social`, `r_organization_social`, `r_organization_followers` | `r_member_postAnalytics`, `r_member_profileAnalytics`, `rw_organization_admin`, `r_organization_social`, `r_organization_followers` | `w_member_social`, `w_member_social_feed`, `w_organization_social`, `w_organization_social_feed`, `r_organization_social`, `r_organization_social_feed` | none | `r_ads`, `rw_ads`, `r_ads_reporting`, `r_marketing_leadgen_automation`, `rw_conversions` | `openid`, `profile`, `email`, `r_basicprofile`, `rw_organization_admin` | | twitter | `tweet.write`, `media` | (in the always-requested set) | `tweet.write`, `like.write`, `tweet.moderate.write` | `dm.read`, `dm.write`, `media` | none | `tweet.read`, `users.read`, `offline.access` | | tiktok | `video.publish`, `video.upload` | `user.info.stats`, `user.insights`, `video.list`, `video.insights` | `comment.list`, `comment.list.manage`, `video.list` | `message.list.read`, `message.list.send`, `message.list.manage` | none | `user.info.basic`, `user.info.username`, `user.info.profile`, `user.account.type`, `video.list` | | youtube | `youtube.upload` | `yt-analytics.readonly` | `youtube.force-ssl` | none | none | `youtube` | | threads | `threads_content_publish`, `threads_manage_replies`, `threads_delete` | `threads_manage_insights` | `threads_content_publish`, `threads_read_replies`, `threads_manage_replies`, `threads_delete` | none | none | `threads_basic` | | reddit | `submit`, `read`, `mysubreddits`, `flair`, `history`, `edit` | `read`, `history` | `read`, `history`, `edit`, `vote` | `privatemessages` | none | `identity` | | pinterest | `boards:write`, `pins:read`, `pins:write` | `pins:read`, `user_accounts:read` | none | none | `ads:read`, `ads:write`, `boards:write`, `pins:read`, `pins:write` | `boards:read`, `user_accounts:read` | | googlebusiness | `business.manage` | `business.manage` | `business.manage` | none | none | `business.manage`, `userinfo.profile`, `userinfo.email` | | slack | `chat:write`, `chat:write.public`, `chat:write.customize`, `files:write`, `files:read` | none | none | `chat:write`, `chat:write.customize`, `files:write`, `files:read`, `channels:history`, `groups:history`, `im:history`, `mpim:history`, `im:read`, `im:write`, `mpim:read`, `users:read`, `reactions:read`, `reactions:write` | none | `channels:join`, `channels:read`, `groups:read`, `team:read` |  Google and Microsoft accounts use the mailbox areas instead (`scopes` is required there):  | Platform | `email` | `calendar` | `files` | `contacts` | Always requested | |---|---|---|---|---|---| | google | `gmail.modify` | `calendar` | `drive.file` (only files Zernio created or the user picked, see the Files tag) | `contacts.readonly` | `openid`, `userinfo.email`, `userinfo.profile` | | microsoft | `Mail.ReadWrite`, `Mail.Send` | `Calendars.ReadWrite` | `Files.ReadWrite` | `Contacts.Read` | `openid`, `profile`, `email`, `offline_access`, `User.Read` |  Areas accumulate: reconnecting with more areas widens the grant, and `GET /v1/accounts/{accountId}/health` reports the result.  On amazonads, `scopes` takes `ads` or `ads_read`: the consent is unchanged and `ads_read` makes the connection read-only in Zernio. Left out, a reconnect keeps the connection's access.  `ads_read` (facebook, linkedin, pinterest) connects ads read-only:  - It asks for the ads read scopes and the platform's always-requested scopes (table above): facebook `ads_read`, `pages_show_list` and `pages_read_engagement`; linkedin `r_ads` and `r_ads_reporting`; pinterest `ads:read` and `pins:read`. Nothing that can change ads or audiences, or read leads, is requested. LinkedIn also leaves out `rw_organization_admin`, so no Company Page picker opens. - Ad reads and insights work. Every ad write through a connection made with `ads_read` and without `ads` answers 403 `ads_connection_read_only`. - Reconnect with `ads` to give it write access. - To connect a Meta ad account read-only, use `GET /v1/connect/facebook/ads?scopes=ads_read`.  On tiktok, a connect without `posting` returns 409 `INVALID_RESOURCE_STATE` (`param: scopes`) when the profile already holds an account from Zernio's older TikTok app: that account can only be replaced by a grant that includes posting.
$login_hint = 'login_hint_example'; // string | google and microsoft only: pre-fills the account picker with this address so the user lands on the right mailbox.
$headless = false; // bool | When true, the user is redirected to your redirect_url with raw OAuth data (code, state) instead of Zernio's default account selection UI. Use this to build a custom connect experience.
$login_method = 'instagram_login'; // string | Instagram only: which of the two Instagram connection methods to use. Ignored for every other platform.  - `instagram_login` (default when omitted): the Instagram Login dialog. The user authorizes their Instagram professional account directly, no Facebook Page required. Exception: if omitted and `reconnectAccountId` names an account connected with `facebook_login`, the reconnect keeps that method. - `facebook_login`: the Facebook Login dialog (\"Instagram API with Facebook Login\"). The user authorizes a Facebook Page with a linked Instagram professional account, and every API call for that account runs through the Page. Use it when the customer manages Instagram through a Page and expects the Facebook consent screen.  With `facebook_login` the user picks a Page, so the callback continues at the account-selection step, `/v1/connect/instagram/select-account`. The default `instagram_login` has no selection step and connects directly.  `facebook_login` supports `headless=true` like the other selection platforms. The callback redirects to your `redirect_url` with `profileId`, `tempToken`, `platform=instagram`, `step=select_account`, `userProfile` and `connect_token`.  `userProfile` is the Facebook user's profile, same shape and encoding as the Facebook `step=select_page` redirect. Pass `profileId`, `tempToken` and `connect_token` into the select-account endpoints to finish.
$onboarding = 'onboarding_example'; // string | WhatsApp only. Ignored for every other platform. Controls which screen Meta's Embedded Signup popup shows.  If omitted, the connection defaults to coexistence (same as `business_app` below), preserving existing behavior for numbers already on the WhatsApp Business app.  `api`: standard Embedded Signup, showing Meta's WABA/number picker. Use this to connect a phone number already on Cloud API elsewhere.  `business_app`: coexistence, i.e. 'Connect existing WhatsApp Business app' (a number shared between Cloud API and the consumer WhatsApp Business app).
$signup = 'signup_example'; // string | WhatsApp only. Rejected with 400 `INVALID_FIELD_VALUE` on any other platform.  `hosted`: `authUrl` points at a Zernio-hosted page on zernio.com instead of Meta's OAuth dialog, and the response carries `authUrl` only (no `state`). That page opens Meta's Embedded Signup popup itself, so it connects exactly the WhatsApp Business Account and number the user picked in the popup.  **When to use it**: your users' Facebook logins manage several WhatsApp accounts. On the default redirect flow Meta only returns an authorization code, so when that login can see more than one number the user lands on Zernio's number picker and has to choose again.  **Flow**: nothing to embed and no domain setup. Send the user to `authUrl`; they come back to `redirect_url` with the same params as the redirect flow.  - Success: `connected=whatsapp`, `profileId`, `accountId`, `username` (plus `connect_token` for API-key callers). - Failure: `error` and `platform=whatsapp`, with the same values and extras as the redirect flow (see below), plus two of its own.  Redirect-flow failures: `one_whatsapp_per_profile`, `whatsapp_number_already_connected`, `whatsapp_number_pinned_to_profile` and `whatsapp_coexistence_not_registered` with `is_user_fixable=true`; `payment_required` with `reason` and `dashboard_url`; `whatsapp_error` with `error_message` when Meta reported one.  Hosted-only failures:  - `connection_cancelled`: the popup was closed before finishing (`error_message` carries Meta's last reported step or error when there is one). - `session_expired`: the user took longer than the 60 minute window the hosted page is valid for. Restart the flow with a new call.  **Same as the redirect flow**: `onboarding` is carried through, and a pre-verified Zernio-provisioned number is attached.  When a previously disconnected account for this profile can simply be re-enabled, this endpoint re-enables it and returns the account directly instead of a URL. `headless` has no effect, because there is no selection step left to hand you.  **The page** shows the same guidance as the Zernio dashboard: a pre-verified Zernio-provisioned number is called out by name (\"choose it in Meta's list, no code will be asked\").  Coexistence and standard signups get their explainer video, and a step-by-step checklist stays visible while Meta's popup is open. Skin it with `brandName`, `primaryColor` and `language` below.
$brand_name = 'brand_name_example'; // string | Your product name, for the two branded pages. Trimmed; 1 to 60 characters.  - With `signup=hosted` (WhatsApp): replaces Zernio in the page title (\"Connect your WhatsApp number to <brandName>\"). - With `welcome=true`: fills the heading (\"<brandName> wants to connect to your <platform>\"). Without it the screen shows Zernio and the Zernio mark.  Both pages keep a Zernio mark: they are co-branded, not white-label. Rejected with 400 `INVALID_FIELD_VALUE` without `signup=hosted` or `welcome=true`. Sealed into the page link at issue time, so editing the URL cannot change it.
$primary_color = 'primary_color_example'; // string | Hex colour (`#RRGGBB`) for the primary button on the hosted WhatsApp signup page (`signup=hosted`) or the welcome screen (`welcome=true`). Validated server-side; anything else is a 400 `INVALID_FIELD_VALUE`. Rejected without one of the two.
$welcome = True; // bool | Any platform. When `true`, `authUrl` points to a Zernio-hosted welcome screen showing your brand next to the platform (\"<brandName> wants to connect to your <platform>\"). Its button reads Connecting for about a second, then sends the user to the platform's authorization screen with no click.  The rest of the flow is unchanged.  - `brandName`, `logoUrl`, `primaryColor` and `welcomeTheme` are optional and default to Zernio's own name, mark and look. - The link is valid for 30 minutes; after that the page asks the user to start again. - The brand also carries to the account and channel pickers Zernio shows after authorization. - With no `redirect_url`, the flow ends on a branded Zernio-hosted page saying whether the account connected, instead of the Zernio dashboard. - Cannot be combined with `headless=true` or `signup=hosted` (400 `INVALID_FIELD_VALUE`). - The platform's authorization screen still names the Zernio app.  Recommended. When left out, the screen is shown if the workspace saved it as on by default (`PUT /v1/connect/welcome-screen`), except with `headless=true` or `signup=hosted`. Pass `false` to skip it.  Branding you leave out of the call comes from those saved settings, and a `welcomeTheme` you send is merged key by key over the saved theme.
$welcome_theme = 'welcome_theme_example'; // string | Welcome screen only (`welcome=true`). A URL-encoded JSON object that restyles and rewords the screen. All keys are optional.  - **Copy**: `heading` (up to 120 characters); `trustLine`, `consentLine` and `statusLine` (up to 200 each, `statusLine` being the line above the button); `buttonLabel` (up to 30, the label of the link the button becomes if the redirect stalls). - **Closing page** (shown when there is no `redirect_url`): `successHeading` and `errorHeading` (up to 120), `successBody` and `errorBody` (up to 200). All copy may contain the placeholders `{brand}` and `{platform}`. - **Colors**: `primaryColor` (the button), `accentColor` (the header gradient, built as a scale of that colour, and the icons), `pageColor`, `cardColor` and `textColor`, all as `#RRGGBB`. - **Style**: `cornerRadius` as an integer from 0 to 24 (pixels); `font` as `sans`, `serif` or `mono`; `bannerStyle` as `waves` (default, halftone waves in `accentColor`), `solid` (a flat tint of `accentColor`) or `plain` (no banner fill); `halftone`, the former default, is still accepted and shows as `waves`. - **Icons**: `trustLineIcon` (default `shield`) and `consentLineIcon` (default `user`), each one of `shield`, `lock`, `link`, `check`, `user`, `sparkles` or `none`. - **Visibility**: `hide`, an array of any of `heading`, `trustLine`, `consentLine`, `statusLine`, `successBody` and `errorBody`, removes those lines from the screens. - **Links**: `termsUrl` and `privacyUrl` (https, up to 2048 characters) add small Terms and Privacy links at the bottom of every hosted screen.  A `primaryColor` here wins over the `primaryColor` parameter. Unknown keys, invalid JSON or an invalid value are a 400 `INVALID_FIELD_VALUE`. Rejected when the welcome screen is not shown.  Example: `{\"heading\":\"Link your {platform} to {brand}\",\"cardColor\":\"#FFF7ED\",\"cornerRadius\":12}`.
$logo_url = 'logo_url_example'; // string | Welcome screen only (`welcome=true`): https URL of your logo, shown in a square tile, so use a square image. Without it the tile shows the first letter of `brandName`, or the Zernio mark when there is no `brandName` either. Rejected with 400 `INVALID_FIELD_VALUE` when the welcome screen is not shown.
$language = 'language_example'; // string | Hosted signup page only (`signup=hosted`, WhatsApp): language of the page and its follow-along guide. Explainer videos stay in English. Default `en`. Rejected without `signup=hosted`.
$handoff = false; // bool | Let the user finish on their phone. When `true`, the response also carries `handoff`. Show `handoff.url` as a QR code in your app (any QR library); the user scans it and the welcome screen opens on the phone, already carrying this connect.  They log in to the platform there without signing in to anything else. The phone ends on a Zernio result screen telling them to go back to their computer.  - Learn the outcome by polling `GET /v1/connect/handoffs/{handoffId}` (every 2 to 5 seconds is fine) or from the `account.connected` webhook. - Shows the welcome screen with your branding parameters or saved settings. - Cannot be combined with `welcome=false`, `headless=true`, `signup`, `redirect=true` or `redirect_url` (400 `INVALID_FIELD_VALUE`). - `handoff.url` works for 30 minutes. - When the account is re-enabled straight away, the response carries `account` instead, as without `handoff`.

try {
    $result = $apiInstance->getConnectUrl($platform, $profile_id, $reconnect_account_id, $oauth_app_id, $purpose, $expected_platform_user_id, $expected_username, $expected_phone_number, $force_reauth, $allow_no_location, $redirect_url, $scopes, $login_hint, $headless, $login_method, $onboarding, $signup, $brand_name, $primary_color, $welcome, $welcome_theme, $logo_url, $language, $handoff);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getConnectUrl: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **platform** | **string**| Social media platform to connect. &#x60;snapchat&#x60; is a closed beta with no public release date: it returns 403 &#x60;PLATFORM_BETA_RESTRICTED&#x60; until the account is approved. | |
| **profile_id** | **string**| Your Zernio profile ID (get from /v1/profiles). For WhatsApp, a Zernio-provisioned number can only be connected on the profile it was provisioned to; connecting from any other profile is rejected with a 409. | |
| **reconnect_account_id** | **string**| Refresh this existing account: a Zernio account id of the same platform on this profile (otherwise 400).  The OAuth callback and the selection endpoints (select-page, select-organization, select-board, select-location, Instagram and Snapchat selection) refuse with &#x60;reconnect_account_mismatch&#x60; a login that would write to a different account of the platform on this profile instead of this one.  In headless mode the marker travels in the redirect_url we hand you, so pass that URL back unchanged to the selection endpoint. On X it counts toward the OAuth state limit described under redirect_url. | [optional] |
| **oauth_app_id** | **string**| Connect through one of your own OAuth apps (see /v1/connect/oauth-apps), so the consent screen shows your app and the platform&#39;s limits are your app&#39;s. Without it the connect runs on Zernio&#39;s app, whatever apps the workspace has saved.  - Only platforms listed in &#x60;platforms&#x60; of GET /v1/connect/oauth-apps accept an app. Any other returns 400, and so do ads connects (&#x60;adsConnect&#x3D;true&#x60; in the redirect URL). - Connects that end on a destination picker also return 400, except Facebook Pages, Google Business locations, Pinterest boards and Snapchat public profiles (Instagram through Facebook Login, for example). - A LinkedIn connect through an app saves the member&#39;s own profile: organization pages, and mention lookups, stay on Zernio&#39;s app. - The connect requests the app&#39;s &#x60;scopeAreas&#x60;. &#x60;scopes&#x60; may narrow them but not add an area the app does not enable (400). - If the user does not grant every requested area, the account still connects and the redirect carries &#x60;missing_permissions&#x3D;&lt;areas&gt;&#x60; (the headless POST returns &#x60;missingPermissions&#x60;). - A Microsoft login that connected with &#x60;email&#x60; or &#x60;calendar&#x60; but has no Exchange Online mailbox still connects (files work), and the redirect carries &#x60;mailboxNotice&#x3D;mailbox_not_available&#x60;. Mail and calendar requests then answer 412 &#x60;mailbox_not_available&#x60;. - If the platform refuses a permission your app is not approved for, the redirect carries &#x60;error&#x3D;oauth_app_scope_not_allowed&#x60;.  The account remembers the app, and token refresh, publishing and inbox run on it. Reconnecting through another app, or without one, moves the account to that app. | [optional] |
| **purpose** | **string**| Connect the account for notifications only. Slack and Telegram only: &#x60;GET /v1/connect/{platform}&#x60; returns 400 for any other platform, and other platforms&#39; own connect endpoints ignore it.  The account is free, receives Zernio notifications, and cannot publish. To publish with it, connect it again without &#x60;purpose&#x60;. Refused with 400 when the channel or chat is already connected for publishing: connect a separate one for notifications. | [optional] |
| **expected_platform_user_id** | **string**| Only connect if the login lands on this platform account. Any other account ends the flow with &#x60;error&#x3D;account_mismatch&#x60; (a 409 &#x60;account_mismatch&#x60; on POST /v1/connect/instagram/select-account) and nothing is written.  Compared with every id the platform reports for the authorized account:  - Any platform: the &#x60;platformUserId&#x60; of a Zernio account on this platform. - Instagram: either the app-scoped id or the professional account id (&#x60;metadata.instagramScopedId&#x60;, the &#x60;17841...&#x60; id that Facebook Login accounts hold as platformUserId). - TikTok: open_ids are app-scoped, so an id from your own TikTok app never matches. Use expectedUsername there.  Honoured by the OAuth callback (every platform that connects without a selection step, Instagram Login included) and by the Instagram selection step. On the other selection endpoints you choose the destination yourself.  In headless mode the marker travels in the redirect_url we hand you, so pass that URL back unchanged. On X it counts toward the OAuth state limit described under redirect_url. | [optional] |
| **expected_username** | **string**| Only connect if the authorized account&#39;s handle is this one (case-insensitive, a leading @ is ignored). Otherwise the flow ends with &#x60;error&#x3D;account_mismatch&#x60; and &#x60;error_message&#x60; naming the handle that was authorized, and nothing is written.  Same coverage and transport as expectedPlatformUserId; when both are sent, both must match. Use this on a first connection, where you hold the handle the user typed but no Zernio id yet. | [optional] |
| **expected_phone_number** | **string**| WhatsApp with &#x60;signup&#x3D;hosted&#x60; only; ignored on other flows. The number (E.164) the user must connect. If they pick a different number in Meta&#39;s popup, the hosted page ends with a 409 &#x60;NUMBER_MISMATCH&#x60; naming the number they picked, and nothing is saved.  The full international number is compared, country code included. A number that differs only in its country code, or shares only its last digits, is a mismatch.  The only spellings treated as the same number are national re-spellings of one line, such as a Brazilian mobile with or without its ninth digit, or a Mexican mobile with or without the &#x60;1&#x60; after &#x60;+52&#x60;.  The pin is held server-side on the connect token, not in the hosted page URL, so removing it from the URL does not lift it.  It is also enforced on late completions: when the browser closes before the signup finishes, Zernio only connects the number in the background if it matches.  Use it to reconnect a known number safely. For a number bought from Zernio, the hosted page already expects that number and this value is ignored. | [optional] |
| **force_reauth** | **bool**| Instagram Login only (the default loginMethod); ignored elsewhere. Makes Instagram show its login page and ask for the credentials of the account to connect, even when another Instagram account is logged in on the device or app. Also hides the Facebook login option on that page.  Use it when the person connecting manages several Instagram accounts on one phone: otherwise Instagram logs in, and converts to a professional account, whichever account is active, before any consent screen. Pair it with expectedUsername to also refuse a wrong account at the end. | [optional] [default to false] |
| **allow_no_location** | **bool**| Google Business only (&#x60;platform&#x3D;googlebusiness&#x60;); any other platform answers 400. Lets a Google account with no Business Profile location finish the connect instead of ending with &#x60;error&#x3D;no_google_locations&#x60;.  The selection step (&#x60;step&#x3D;select_location&#x60;, or the hosted page) then lists no locations. Call &#x60;POST /v1/connect/googlebusiness/select-location&#x60; without &#x60;locationId&#x60; or &#x60;locations&#x60; to connect the account with no location (&#x60;needsLocation: true&#x60;).  Without it, a sign-in that lists no location still ends with &#x60;no_google_locations&#x60;. The marker travels in the redirect_url we hand you, so pass that URL back unchanged in headless mode. | [optional] [default to false] |
| **redirect_url** | **string**| Your custom redirect URL after the connection completes. It MUST be an absolute http(s) URL or a custom app scheme for mobile deeplinks (e.g. myapp://callback). A relative path is rejected with 400 &#x60;INVALID_REDIRECT_URL&#x60;.  Redirects go straight to your &#x60;redirect_url&#x60; (both &#x60;http(s)&#x60; URLs and custom app schemes like &#x60;myapp://callback&#x60;) with the parameters below appended.  **X (twitter) length limit:** X caps the OAuth &#x60;state&#x60; at 500 characters and &#x60;redirect_url&#x60; travels directly inside it. Its URL-encoded form must be at most 258 characters for API callers, 310 for dashboard sessions.  In headless mode the appended &#x60;headless&#x3D;true&#x60; counts toward that limit. A longer URL is rejected with 400 &#x60;INVALID_REDIRECT_URL&#x60;, naming how much to trim.  **Success params** are appended with the URL API, so an existing query string is preserved:  - Standard mode: connected&#x3D;{platform}&amp;profileId&#x3D;X&amp;accountId&#x3D;Y&amp;username&#x3D;Z. - X on prepaid-balance billing at a $0 balance: &#x60;billingNotice&#x3D;x_balance_required&#x60; is added. The account is connected, but X posts wait or are refused (402 &#x60;insufficient_balance&#x60;) until the balance is funded. - The login landed on an account the profile already had connected, on a connect that named none (no &#x60;reconnectAccountId&#x60;, &#x60;expectedUsername&#x60; or &#x60;expectedPlatformUserId&#x60;): &#x60;accountNotice&#x3D;already_connected&#x60; is added. No new account was added: &#x60;accountId&#x60; is that account, with its connection refreshed. - Platforms sign in whoever is logged in on the device, so to connect a different account the user logs out of the platform first, or uses a private window. On Instagram Login, &#x60;forceReauth&#x3D;true&#x60; asks for the credentials of the account to connect instead. - Headless mode: OAuth data params for platforms requiring selection (e.g. LinkedIn orgs, Facebook pages). If no selection is needed, the account is created directly and the redirect includes accountId.  **Failure params:** the browser goes to the same redirect_url with &#x60;error&#x60; and &#x60;platform&#x60; appended (always present). &#x60;error_message&#x60;, &#x60;is_user_fixable&#x60;, &#x60;reason&#x60;, &#x60;dashboard_url&#x60;, &#x60;missing_scopes&#x60;, &#x60;error_reason&#x60; and the &#x60;platform_error*&#x60; params are conditional: treat them as optional.  An error Instagram shows on its own page never reaches redirect_url, for example when the user cancels the switch to a professional account. If no redirect arrives in time, offer a retry with a new connect URL.  Your own query params are kept on every redirect, but ours overwrite one of yours with the same name. On an error redirect we remove the internal &#x60;headless&#x60;, &#x60;adsConnect&#x60;, &#x60;adsScope&#x60;, &#x60;reconnectAccountId&#x60;, &#x60;expectedPlatformUserId&#x60; and &#x60;expectedUsername&#x60; markers added during the flow.  **Correlation** params appear on every redirect from an OAuth callback (success and failure) and on the &#x60;redirect_url&#x60; returned by the selection endpoints such as POST /v1/connect/facebook/select-page:  - &#x60;request_id&#x60;: the id we log that request under. Quote it when reporting a problem. - &#x60;stage&#x60;: where the flow ended. &#x60;authorize&#x60; &#x3D; the platform&#39;s consent dialog returned an error or denial instead of a code. &#x60;callback&#x60; &#x3D; we processed the returned code (success, a selection step, or a failure). - &#x60;stage&#x60; &#x3D; &#x60;select_page&#x60;: the destination-selection endpoint (page, account, organization, board, location, profile or phone number) completed it.  **Error details:**  - &#x60;oauth_denied&#x60;: carries &#x60;error_message&#x60; and, when the platform sent them, its own &#x60;platform_error&#x60; (e.g. &#x60;access_denied&#x60;), &#x60;platform_error_reason&#x60; (e.g. &#x60;user_denied&#x60;) and &#x60;platform_error_description&#x60; (truncated to 500 characters). &#x60;is_user_fixable&#x3D;true&#x60; when the platform reported that the user cancelled or declined. - &#x60;no_facebook_pages&#x60;: comes with &#x60;is_user_fixable&#x3D;true&#x60;, an &#x60;error_message&#x60; telling the user to click \&quot;Edit previous settings\&quot; in Meta&#39;s dialog and tick the Page (or create one), and &#x60;error_reason&#x60; when Meta&#39;s token debug answered (values below). - &#x60;code_already_redeemed&#x60;: an earlier request already processed this authorization code and its result could not be replayed (a repeat from the same client gets that result instead). Not a failure: check GET /v1/accounts or wait for the &#x60;account.connected&#x60; webhook. - &#x60;missing_google_permissions&#x60; (YouTube, Google Business and Google Ads): the user unchecked permissions on Google&#39;s consent screen. Always with &#x60;is_user_fixable&#x3D;true&#x60;. When Google reported granted scopes, &#x60;missing_scopes&#x60; lists the requested scopes not granted (comma-separated). Ask the user to connect again keeping every permission checked. - &#x60;no_youtube_channel&#x60;: Google authorized the account but it has no YouTube channel we can connect. Always with &#x60;is_user_fixable&#x3D;true&#x60; and an &#x60;error_message&#x60;. - &#x60;account_suspended&#x60;: the account owner is on a hold, so no account can be connected until it is lifted. Connecting again does not help. - &#x60;platform_account_limit&#x60;: a legacy plan limited to N profiles already has N accounts of this platform connected. - &#x60;oauth_app_unavailable&#x60;: the connect named one of your own OAuth apps (&#x60;oauthAppId&#x60;) that can no longer be used. Comes with &#x60;is_user_fixable&#x3D;true&#x60; and an &#x60;error_message&#x60;. - &#x60;oauth_app_scope_not_allowed&#x60;: the platform refused a requested scope for your own OAuth app (&#x60;invalid_scope&#x60;). Ask for fewer scopes or get the app approved for them.  Usual causes of &#x60;no_youtube_channel&#x60;: the user picked their personal Google identity instead of the Brand Account in Google&#39;s account chooser, they only have YouTube Studio access (not Brand Account owner or manager), or the account has no channel yet.  &#x60;error_reason&#x60; values for &#x60;no_facebook_pages&#x60;:  - &#x60;pages_permission_declined&#x60;: the user declined the pages_show_list permission. - &#x60;no_pages_granted&#x60;: the permission was granted with no Page ticked. Meta reports a user who manages no Page the same way, so this covers both. - &#x60;granted_pages_not_listed&#x60;: Pages were ticked but Meta listed none the user can manage, and a direct read of each ticked Page returned no access token.  **Headless &#x60;userProfile&#x60;:** on headless Facebook success (&#x60;step&#x3D;select_page&#x60;) and headless Instagram &#x60;facebook_login&#x60; success (&#x60;step&#x3D;select_account&#x60;), &#x60;userProfile&#x60; is JSON percent-encoded once before being set as a query param, so it is encoded twice on the wire.  After your framework decodes the query string once, run one more decodeURIComponent (or equivalent), then JSON.parse it. &#x60;tempToken&#x60; and &#x60;connect_token&#x60; are plain values.  **Error values.** This list is NOT exhaustive and new values may be added at any time: treat an unrecognized value as a generic failure rather than matching exhaustively. Existing values are not renamed or removed without notice.  - OAuth and callback: &#x60;oauth_denied&#x60;, &#x60;invalid_callback&#x60;, &#x60;invalid_state&#x60;, &#x60;unsupported_platform&#x60;, &#x60;connection_failed&#x60;, &#x60;internal_error&#x60;, &#x60;token_exchange_failed&#x60;, &#x60;byok_config_error&#x60;, &#x60;personal_account_not_supported&#x60;, &#x60;missing_google_permissions&#x60;, &#x60;missing_tiktok_permissions&#x60;, &#x60;platform_requires_destination&#x60;, &#x60;reconnect_account_mismatch&#x60;, &#x60;account_mismatch&#x60;, &#x60;instagram_login_method_mismatch&#x60;, &#x60;invalid_request&#x60;, &#x60;code_already_redeemed&#x60;, &#x60;oauth_app_unavailable&#x60;, &#x60;oauth_app_scope_not_allowed&#x60;. - Access and limits: &#x60;profile_not_found&#x60;, &#x60;invalid_profile_id&#x60;, &#x60;access_denied&#x60;, &#x60;account_suspended&#x60;, &#x60;account_limit_exceeded&#x60;, &#x60;platform_account_limit&#x60;, &#x60;profile_limit_exceeded&#x60;, &#x60;payment_required&#x60;. - Destination selection: &#x60;no_facebook_pages&#x60;, &#x60;facebook_pages_error&#x60;, &#x60;no_google_locations&#x60;, &#x60;google_locations_error&#x60;, &#x60;google_permission_denied&#x60;, &#x60;no_snapchat_public_profiles&#x60;, &#x60;snapchat_profiles_error&#x60;, &#x60;no_youtube_channel&#x60;, &#x60;discord_no_guild&#x60;, &#x60;slack_no_team&#x60;. - WhatsApp: &#x60;whatsapp_error&#x60;, &#x60;one_whatsapp_per_profile&#x60;, &#x60;whatsapp_number_already_connected&#x60;, &#x60;whatsapp_number_pinned_to_profile&#x60;, &#x60;whatsapp_coexistence_not_registered&#x60;, &#x60;connection_cancelled&#x60;. - Google Ads (platform&#x3D;googleads): &#x60;google_ads_auth_failed&#x60;, &#x60;google_ads_invalid_state&#x60;, &#x60;google_ads_access_denied&#x60;, &#x60;google_ads_config_error&#x60;, &#x60;google_ads_token_failed&#x60;, &#x60;google_ads_quota_exhausted&#x60;, &#x60;google_ads_no_ad_accounts&#x60;, &#x60;google_ads_callback_error&#x60;. - TikTok Ads (platform&#x3D;tiktokads): &#x60;tiktok_ads_auth_failed&#x60;, &#x60;tiktok_ads_invalid_state&#x60;, &#x60;tiktok_ads_access_denied&#x60;, &#x60;tiktok_ads_config_error&#x60;, &#x60;tiktok_ads_token_failed&#x60;, &#x60;tiktok_ads_account_not_found&#x60;, &#x60;tiktok_ads_callback_error&#x60;. - X Ads (platform&#x3D;xads): &#x60;x_ads_denied&#x60;, &#x60;x_ads_auth_failed&#x60;, &#x60;x_ads_config_error&#x60;, &#x60;x_ads_account_not_found&#x60;, &#x60;x_ads_state_error&#x60;, &#x60;x_ads_token_failed&#x60;, &#x60;x_ads_token_missing&#x60;, &#x60;x_ads_callback_error&#x60;. - Reddit Ads (platform&#x3D;redditads): &#x60;reddit_ads_auth_failed&#x60;, &#x60;reddit_ads_invalid_state&#x60;, &#x60;reddit_ads_access_denied&#x60;, &#x60;reddit_ads_scope_not_granted&#x60;, &#x60;reddit_ads_no_ad_accounts&#x60;, &#x60;reddit_ads_callback_error&#x60;. - Microsoft Ads (platform&#x3D;microsoftads): &#x60;microsoft_ads_auth_failed&#x60;, &#x60;microsoft_ads_invalid_state&#x60;, &#x60;microsoft_ads_access_denied&#x60;, &#x60;microsoft_ads_scope_not_granted&#x60;, &#x60;microsoft_ads_unknown_user&#x60;, &#x60;microsoft_ads_no_ad_accounts&#x60;, &#x60;microsoft_ads_callback_error&#x60;. - Snapchat Ads (platform&#x3D;snapchatads): &#x60;snapchat_ads_auth_failed&#x60;, &#x60;snapchat_ads_invalid_state&#x60;, &#x60;snapchat_ads_access_denied&#x60;, &#x60;snapchat_ads_no_ad_accounts&#x60;, &#x60;snapchat_ads_callback_error&#x60;. - Shopify (platform&#x3D;shopify): &#x60;shopify_auth_failed&#x60;, &#x60;shopify_config_error&#x60;, &#x60;shopify_invalid_state&#x60;, &#x60;shopify_invalid_hmac&#x60;, &#x60;shopify_invalid_shop&#x60;, &#x60;shopify_missing_scopes&#x60;, &#x60;shopify_callback_error&#x60;.  Notes:  1. On this endpoint every upstream OAuth error collapses into &#x60;oauth_denied&#x60;, with the provider&#39;s values in the &#x60;platform_error*&#x60; params. The dedicated ads flows differ: they use their own denial slugs, and &#x60;google_ads_auth_failed&#x60; and &#x60;tiktok_ads_auth_failed&#x60; may carry the provider&#39;s raw error string in &#x60;error_message&#x60;. 2. On the tiktok and twitter ads flows &#x60;platform&#x60; carries the ads platform id (&#x60;tiktokads&#x60;, &#x60;xads&#x60;), not the value in the request path. The googleads, redditads, microsoftads, snapchatads and shopify flows report &#x60;googleads&#x60;, &#x60;redditads&#x60;, &#x60;microsoftads&#x60;, &#x60;snapchatads&#x60; and &#x60;shopify&#x60;. 3. &#x60;missing_tiktok_permissions&#x60;: the TikTok authorization left out a permission the already-connected account needs, so nothing changed and it keeps working as before. User-fixable: connect again and accept every permission on TikTok&#39;s screen. 4. &#x60;instagram_login_method_mismatch&#x60;: an Instagram Login authorization landed on a profile whose Instagram account is connected through Facebook Login, so nothing changed. To refresh it, connect again with &#x60;loginMethod&#x3D;facebook_login&#x60;. To move it to Instagram Login, disconnect it first. | [optional] |
| **scopes** | **string**| Comma-separated permission areas to request instead of the platform&#39;s full permission set.  **Values:** &#x60;read&#x60; (the read-only preset, below), or &#x60;posting&#x60;, &#x60;analytics&#x60;, &#x60;comments&#x60;, &#x60;messaging&#x60;, &#x60;comments_read&#x60;, &#x60;messaging_read&#x60;, &#x60;ads&#x60;, &#x60;ads_read&#x60;; on google and microsoft, &#x60;email&#x60;, &#x60;calendar&#x60;, &#x60;files&#x60;, &#x60;contacts&#x60;, &#x60;directory&#x60;; on microsoft only, &#x60;shared_mailboxes&#x60;. &#x60;directory&#x60; adds people search (Google: &#x60;directory.readonly&#x60; and &#x60;contacts.other.readonly&#x60;; Microsoft: &#x60;People.Read&#x60; and &#x60;User.ReadBasic.All&#x60;).  &#x60;shared_mailboxes&#x60; (Microsoft only) adds &#x60;Mail.ReadWrite.Shared&#x60; and &#x60;Mail.Send.Shared&#x60;, so the account can add shared mailboxes it has access to with &#x60;POST /v1/email/shared-mailboxes&#x60;. Pass it next to &#x60;email&#x60;. To add it to a connected account, reconnect with &#x60;scopes&#x3D;email,shared_mailboxes&#x60;.  **Default:** omit it (what the dashboard does) to request everything the platform supports. Google and microsoft REQUIRE it (400 &#x60;INVALID_FIELD_VALUE&#x60; when absent) because their consent screens are reviewed per area.  When present, the consent dialog asks only for the scopes behind those areas, plus the scopes every connection needs (identity, token refresh, listing the pages, organizations or channels the user picks from).  - Scopes never asked for are absent from the account&#39;s &#x60;permissions&#x60;. The account keeps the requested areas in &#x60;scopeAreas&#x60;. - The health endpoints judge the account against those areas: an area never asked for reads &#x60;not_requested&#x60; and does not make it unhealthy, so an &#x60;analytics&#x60;-only account reports &#x60;canPost: false&#x60; with &#x60;status: healthy&#x60;. - A &#x60;posting&#x60;-only account cannot read analytics or the inbox until reconnected with more areas. - First comments need &#x60;comments&#x60;: a &#x60;posting&#x60;-only account publishes the post and skips the first comment. - Scopes in none of the areas (X likes, bookmarks and follows, Pinterest ads-only extras) are requested only when the parameter is omitted.  **Supported on** facebook, instagram (both login methods), linkedin, twitter, tiktok, youtube, threads, reddit, pinterest, googlebusiness and slack (via &#x60;GET /v1/connect/slack&#x60;).  **Rejected** with 400 &#x60;INVALID_FIELD_VALUE&#x60; (&#x60;param: scopes&#x60;) on bluesky, telegram, discord, snapchat and whatsapp (their dialog cannot be reduced), and for an empty list or an unknown area. Bluesky, Discord and Snapchat still take &#x60;read&#x60;, &#x60;comments_read&#x60; and &#x60;messaging_read&#x60; (see Read-only accounts); Telegram and WhatsApp have no read-only option yet.  **Read-only accounts.** &#x60;scopes&#x3D;read&#x60; connects the account read-only. It expands to &#x60;analytics,comments_read,messaging_read&#x60;.  - &#x60;comments_read&#x60; and &#x60;messaging_read&#x60; can also be listed on their own, e.g. &#x60;scopes&#x3D;posting,comments_read&#x60;. - A read area asks the platform for the same scopes as its write area where the platform cannot separate read from write (Meta comments and inbox, X, TikTok, Reddit, YouTube). Zernio refuses the writes itself. - Platforms whose dialog cannot be reduced (e.g. discord) show the full consent and store the account read-only. - Analytics, comments and the inbox read as usual. - Publishing (&#x60;POST /v1/posts&#x60;, &#x60;PUT /v1/posts/{postId}&#x60;, retry), comment writes (reply, edit, delete, hide, like, pin, private reply) and messages (send, start a conversation) answer 403 &#x60;account_read_only&#x60; (&#x60;permission_error&#x60;). - &#x60;details.requiredScope&#x60; names the missing area: &#x60;posting&#x60;, &#x60;comments&#x60; or &#x60;messaging&#x60;. With &#x60;posting,comments_read&#x60;, only comment writes get this 403. - Posts already scheduled on the account fail with \&quot;This account was connected read-only. Reconnect it with Posting to publish, then reschedule the post.\&quot; - To give it write access, reconnect it (&#x60;reconnectAccountId&#x60;) without &#x60;scopes&#x60; for full access, or with the area it needs. - Rejected with 400 &#x60;INVALID_FIELD_VALUE&#x60; on google and microsoft: pass their mailbox areas instead. - Accounts connected without &#x60;scopes&#x60;, or with a list that has no read area (e.g. &#x60;scopes&#x3D;analytics&#x60;), keep every write.  What each area asks for, per platform (Google scopes shortened to their last path segment):  | Platform | &#x60;posting&#x60; | &#x60;analytics&#x60; | &#x60;comments&#x60; | &#x60;messaging&#x60; | &#x60;ads&#x60; | Always requested | |---|---|---|---|---|---|---| | facebook | &#x60;pages_manage_posts&#x60;, &#x60;pages_manage_metadata&#x60; | &#x60;read_insights&#x60;, &#x60;pages_read_user_content&#x60; | &#x60;pages_manage_engagement&#x60;, &#x60;pages_read_user_content&#x60;, &#x60;pages_manage_metadata&#x60; | &#x60;pages_messaging&#x60;, &#x60;pages_manage_metadata&#x60; | &#x60;ads_management&#x60;, &#x60;ads_read&#x60;, &#x60;leads_retrieval&#x60;, &#x60;pages_manage_ads&#x60;, &#x60;instagram_basic&#x60;, &#x60;business_management&#x60;, &#x60;pages_manage_metadata&#x60; | &#x60;pages_show_list&#x60;, &#x60;pages_read_engagement&#x60; | | instagram (Instagram Login) | &#x60;instagram_business_content_publish&#x60; | &#x60;instagram_business_manage_insights&#x60; | &#x60;instagram_business_manage_comments&#x60; | &#x60;instagram_business_manage_messages&#x60; | none | &#x60;instagram_business_basic&#x60; | | instagram (&#x60;loginMethod&#x3D;facebook_login&#x60;) | &#x60;instagram_content_publish&#x60; | &#x60;instagram_manage_insights&#x60; | &#x60;instagram_manage_comments&#x60; | &#x60;instagram_manage_messages&#x60; | &#x60;ads_management&#x60;, &#x60;ads_read&#x60;, &#x60;leads_retrieval&#x60;, &#x60;pages_manage_ads&#x60; | &#x60;instagram_basic&#x60;, &#x60;pages_show_list&#x60;, &#x60;pages_read_engagement&#x60;, &#x60;business_management&#x60;, &#x60;pages_messaging&#x60;, &#x60;pages_manage_metadata&#x60; | | linkedin | &#x60;w_member_social&#x60;, &#x60;w_organization_social&#x60;, &#x60;r_organization_social&#x60;, &#x60;r_organization_followers&#x60; | &#x60;r_member_postAnalytics&#x60;, &#x60;r_member_profileAnalytics&#x60;, &#x60;rw_organization_admin&#x60;, &#x60;r_organization_social&#x60;, &#x60;r_organization_followers&#x60; | &#x60;w_member_social&#x60;, &#x60;w_member_social_feed&#x60;, &#x60;w_organization_social&#x60;, &#x60;w_organization_social_feed&#x60;, &#x60;r_organization_social&#x60;, &#x60;r_organization_social_feed&#x60; | none | &#x60;r_ads&#x60;, &#x60;rw_ads&#x60;, &#x60;r_ads_reporting&#x60;, &#x60;r_marketing_leadgen_automation&#x60;, &#x60;rw_conversions&#x60; | &#x60;openid&#x60;, &#x60;profile&#x60;, &#x60;email&#x60;, &#x60;r_basicprofile&#x60;, &#x60;rw_organization_admin&#x60; | | twitter | &#x60;tweet.write&#x60;, &#x60;media&#x60; | (in the always-requested set) | &#x60;tweet.write&#x60;, &#x60;like.write&#x60;, &#x60;tweet.moderate.write&#x60; | &#x60;dm.read&#x60;, &#x60;dm.write&#x60;, &#x60;media&#x60; | none | &#x60;tweet.read&#x60;, &#x60;users.read&#x60;, &#x60;offline.access&#x60; | | tiktok | &#x60;video.publish&#x60;, &#x60;video.upload&#x60; | &#x60;user.info.stats&#x60;, &#x60;user.insights&#x60;, &#x60;video.list&#x60;, &#x60;video.insights&#x60; | &#x60;comment.list&#x60;, &#x60;comment.list.manage&#x60;, &#x60;video.list&#x60; | &#x60;message.list.read&#x60;, &#x60;message.list.send&#x60;, &#x60;message.list.manage&#x60; | none | &#x60;user.info.basic&#x60;, &#x60;user.info.username&#x60;, &#x60;user.info.profile&#x60;, &#x60;user.account.type&#x60;, &#x60;video.list&#x60; | | youtube | &#x60;youtube.upload&#x60; | &#x60;yt-analytics.readonly&#x60; | &#x60;youtube.force-ssl&#x60; | none | none | &#x60;youtube&#x60; | | threads | &#x60;threads_content_publish&#x60;, &#x60;threads_manage_replies&#x60;, &#x60;threads_delete&#x60; | &#x60;threads_manage_insights&#x60; | &#x60;threads_content_publish&#x60;, &#x60;threads_read_replies&#x60;, &#x60;threads_manage_replies&#x60;, &#x60;threads_delete&#x60; | none | none | &#x60;threads_basic&#x60; | | reddit | &#x60;submit&#x60;, &#x60;read&#x60;, &#x60;mysubreddits&#x60;, &#x60;flair&#x60;, &#x60;history&#x60;, &#x60;edit&#x60; | &#x60;read&#x60;, &#x60;history&#x60; | &#x60;read&#x60;, &#x60;history&#x60;, &#x60;edit&#x60;, &#x60;vote&#x60; | &#x60;privatemessages&#x60; | none | &#x60;identity&#x60; | | pinterest | &#x60;boards:write&#x60;, &#x60;pins:read&#x60;, &#x60;pins:write&#x60; | &#x60;pins:read&#x60;, &#x60;user_accounts:read&#x60; | none | none | &#x60;ads:read&#x60;, &#x60;ads:write&#x60;, &#x60;boards:write&#x60;, &#x60;pins:read&#x60;, &#x60;pins:write&#x60; | &#x60;boards:read&#x60;, &#x60;user_accounts:read&#x60; | | googlebusiness | &#x60;business.manage&#x60; | &#x60;business.manage&#x60; | &#x60;business.manage&#x60; | none | none | &#x60;business.manage&#x60;, &#x60;userinfo.profile&#x60;, &#x60;userinfo.email&#x60; | | slack | &#x60;chat:write&#x60;, &#x60;chat:write.public&#x60;, &#x60;chat:write.customize&#x60;, &#x60;files:write&#x60;, &#x60;files:read&#x60; | none | none | &#x60;chat:write&#x60;, &#x60;chat:write.customize&#x60;, &#x60;files:write&#x60;, &#x60;files:read&#x60;, &#x60;channels:history&#x60;, &#x60;groups:history&#x60;, &#x60;im:history&#x60;, &#x60;mpim:history&#x60;, &#x60;im:read&#x60;, &#x60;im:write&#x60;, &#x60;mpim:read&#x60;, &#x60;users:read&#x60;, &#x60;reactions:read&#x60;, &#x60;reactions:write&#x60; | none | &#x60;channels:join&#x60;, &#x60;channels:read&#x60;, &#x60;groups:read&#x60;, &#x60;team:read&#x60; |  Google and Microsoft accounts use the mailbox areas instead (&#x60;scopes&#x60; is required there):  | Platform | &#x60;email&#x60; | &#x60;calendar&#x60; | &#x60;files&#x60; | &#x60;contacts&#x60; | Always requested | |---|---|---|---|---|---| | google | &#x60;gmail.modify&#x60; | &#x60;calendar&#x60; | &#x60;drive.file&#x60; (only files Zernio created or the user picked, see the Files tag) | &#x60;contacts.readonly&#x60; | &#x60;openid&#x60;, &#x60;userinfo.email&#x60;, &#x60;userinfo.profile&#x60; | | microsoft | &#x60;Mail.ReadWrite&#x60;, &#x60;Mail.Send&#x60; | &#x60;Calendars.ReadWrite&#x60; | &#x60;Files.ReadWrite&#x60; | &#x60;Contacts.Read&#x60; | &#x60;openid&#x60;, &#x60;profile&#x60;, &#x60;email&#x60;, &#x60;offline_access&#x60;, &#x60;User.Read&#x60; |  Areas accumulate: reconnecting with more areas widens the grant, and &#x60;GET /v1/accounts/{accountId}/health&#x60; reports the result.  On amazonads, &#x60;scopes&#x60; takes &#x60;ads&#x60; or &#x60;ads_read&#x60;: the consent is unchanged and &#x60;ads_read&#x60; makes the connection read-only in Zernio. Left out, a reconnect keeps the connection&#39;s access.  &#x60;ads_read&#x60; (facebook, linkedin, pinterest) connects ads read-only:  - It asks for the ads read scopes and the platform&#39;s always-requested scopes (table above): facebook &#x60;ads_read&#x60;, &#x60;pages_show_list&#x60; and &#x60;pages_read_engagement&#x60;; linkedin &#x60;r_ads&#x60; and &#x60;r_ads_reporting&#x60;; pinterest &#x60;ads:read&#x60; and &#x60;pins:read&#x60;. Nothing that can change ads or audiences, or read leads, is requested. LinkedIn also leaves out &#x60;rw_organization_admin&#x60;, so no Company Page picker opens. - Ad reads and insights work. Every ad write through a connection made with &#x60;ads_read&#x60; and without &#x60;ads&#x60; answers 403 &#x60;ads_connection_read_only&#x60;. - Reconnect with &#x60;ads&#x60; to give it write access. - To connect a Meta ad account read-only, use &#x60;GET /v1/connect/facebook/ads?scopes&#x3D;ads_read&#x60;.  On tiktok, a connect without &#x60;posting&#x60; returns 409 &#x60;INVALID_RESOURCE_STATE&#x60; (&#x60;param: scopes&#x60;) when the profile already holds an account from Zernio&#39;s older TikTok app: that account can only be replaced by a grant that includes posting. | [optional] |
| **login_hint** | **string**| google and microsoft only: pre-fills the account picker with this address so the user lands on the right mailbox. | [optional] |
| **headless** | **bool**| When true, the user is redirected to your redirect_url with raw OAuth data (code, state) instead of Zernio&#39;s default account selection UI. Use this to build a custom connect experience. | [optional] [default to false] |
| **login_method** | **string**| Instagram only: which of the two Instagram connection methods to use. Ignored for every other platform.  - &#x60;instagram_login&#x60; (default when omitted): the Instagram Login dialog. The user authorizes their Instagram professional account directly, no Facebook Page required. Exception: if omitted and &#x60;reconnectAccountId&#x60; names an account connected with &#x60;facebook_login&#x60;, the reconnect keeps that method. - &#x60;facebook_login&#x60;: the Facebook Login dialog (\&quot;Instagram API with Facebook Login\&quot;). The user authorizes a Facebook Page with a linked Instagram professional account, and every API call for that account runs through the Page. Use it when the customer manages Instagram through a Page and expects the Facebook consent screen.  With &#x60;facebook_login&#x60; the user picks a Page, so the callback continues at the account-selection step, &#x60;/v1/connect/instagram/select-account&#x60;. The default &#x60;instagram_login&#x60; has no selection step and connects directly.  &#x60;facebook_login&#x60; supports &#x60;headless&#x3D;true&#x60; like the other selection platforms. The callback redirects to your &#x60;redirect_url&#x60; with &#x60;profileId&#x60;, &#x60;tempToken&#x60;, &#x60;platform&#x3D;instagram&#x60;, &#x60;step&#x3D;select_account&#x60;, &#x60;userProfile&#x60; and &#x60;connect_token&#x60;.  &#x60;userProfile&#x60; is the Facebook user&#39;s profile, same shape and encoding as the Facebook &#x60;step&#x3D;select_page&#x60; redirect. Pass &#x60;profileId&#x60;, &#x60;tempToken&#x60; and &#x60;connect_token&#x60; into the select-account endpoints to finish. | [optional] [default to &#39;instagram_login&#39;] |
| **onboarding** | **string**| WhatsApp only. Ignored for every other platform. Controls which screen Meta&#39;s Embedded Signup popup shows.  If omitted, the connection defaults to coexistence (same as &#x60;business_app&#x60; below), preserving existing behavior for numbers already on the WhatsApp Business app.  &#x60;api&#x60;: standard Embedded Signup, showing Meta&#39;s WABA/number picker. Use this to connect a phone number already on Cloud API elsewhere.  &#x60;business_app&#x60;: coexistence, i.e. &#39;Connect existing WhatsApp Business app&#39; (a number shared between Cloud API and the consumer WhatsApp Business app). | [optional] |
| **signup** | **string**| WhatsApp only. Rejected with 400 &#x60;INVALID_FIELD_VALUE&#x60; on any other platform.  &#x60;hosted&#x60;: &#x60;authUrl&#x60; points at a Zernio-hosted page on zernio.com instead of Meta&#39;s OAuth dialog, and the response carries &#x60;authUrl&#x60; only (no &#x60;state&#x60;). That page opens Meta&#39;s Embedded Signup popup itself, so it connects exactly the WhatsApp Business Account and number the user picked in the popup.  **When to use it**: your users&#39; Facebook logins manage several WhatsApp accounts. On the default redirect flow Meta only returns an authorization code, so when that login can see more than one number the user lands on Zernio&#39;s number picker and has to choose again.  **Flow**: nothing to embed and no domain setup. Send the user to &#x60;authUrl&#x60;; they come back to &#x60;redirect_url&#x60; with the same params as the redirect flow.  - Success: &#x60;connected&#x3D;whatsapp&#x60;, &#x60;profileId&#x60;, &#x60;accountId&#x60;, &#x60;username&#x60; (plus &#x60;connect_token&#x60; for API-key callers). - Failure: &#x60;error&#x60; and &#x60;platform&#x3D;whatsapp&#x60;, with the same values and extras as the redirect flow (see below), plus two of its own.  Redirect-flow failures: &#x60;one_whatsapp_per_profile&#x60;, &#x60;whatsapp_number_already_connected&#x60;, &#x60;whatsapp_number_pinned_to_profile&#x60; and &#x60;whatsapp_coexistence_not_registered&#x60; with &#x60;is_user_fixable&#x3D;true&#x60;; &#x60;payment_required&#x60; with &#x60;reason&#x60; and &#x60;dashboard_url&#x60;; &#x60;whatsapp_error&#x60; with &#x60;error_message&#x60; when Meta reported one.  Hosted-only failures:  - &#x60;connection_cancelled&#x60;: the popup was closed before finishing (&#x60;error_message&#x60; carries Meta&#39;s last reported step or error when there is one). - &#x60;session_expired&#x60;: the user took longer than the 60 minute window the hosted page is valid for. Restart the flow with a new call.  **Same as the redirect flow**: &#x60;onboarding&#x60; is carried through, and a pre-verified Zernio-provisioned number is attached.  When a previously disconnected account for this profile can simply be re-enabled, this endpoint re-enables it and returns the account directly instead of a URL. &#x60;headless&#x60; has no effect, because there is no selection step left to hand you.  **The page** shows the same guidance as the Zernio dashboard: a pre-verified Zernio-provisioned number is called out by name (\&quot;choose it in Meta&#39;s list, no code will be asked\&quot;).  Coexistence and standard signups get their explainer video, and a step-by-step checklist stays visible while Meta&#39;s popup is open. Skin it with &#x60;brandName&#x60;, &#x60;primaryColor&#x60; and &#x60;language&#x60; below. | [optional] |
| **brand_name** | **string**| Your product name, for the two branded pages. Trimmed; 1 to 60 characters.  - With &#x60;signup&#x3D;hosted&#x60; (WhatsApp): replaces Zernio in the page title (\&quot;Connect your WhatsApp number to &lt;brandName&gt;\&quot;). - With &#x60;welcome&#x3D;true&#x60;: fills the heading (\&quot;&lt;brandName&gt; wants to connect to your &lt;platform&gt;\&quot;). Without it the screen shows Zernio and the Zernio mark.  Both pages keep a Zernio mark: they are co-branded, not white-label. Rejected with 400 &#x60;INVALID_FIELD_VALUE&#x60; without &#x60;signup&#x3D;hosted&#x60; or &#x60;welcome&#x3D;true&#x60;. Sealed into the page link at issue time, so editing the URL cannot change it. | [optional] |
| **primary_color** | **string**| Hex colour (&#x60;#RRGGBB&#x60;) for the primary button on the hosted WhatsApp signup page (&#x60;signup&#x3D;hosted&#x60;) or the welcome screen (&#x60;welcome&#x3D;true&#x60;). Validated server-side; anything else is a 400 &#x60;INVALID_FIELD_VALUE&#x60;. Rejected without one of the two. | [optional] |
| **welcome** | **bool**| Any platform. When &#x60;true&#x60;, &#x60;authUrl&#x60; points to a Zernio-hosted welcome screen showing your brand next to the platform (\&quot;&lt;brandName&gt; wants to connect to your &lt;platform&gt;\&quot;). Its button reads Connecting for about a second, then sends the user to the platform&#39;s authorization screen with no click.  The rest of the flow is unchanged.  - &#x60;brandName&#x60;, &#x60;logoUrl&#x60;, &#x60;primaryColor&#x60; and &#x60;welcomeTheme&#x60; are optional and default to Zernio&#39;s own name, mark and look. - The link is valid for 30 minutes; after that the page asks the user to start again. - The brand also carries to the account and channel pickers Zernio shows after authorization. - With no &#x60;redirect_url&#x60;, the flow ends on a branded Zernio-hosted page saying whether the account connected, instead of the Zernio dashboard. - Cannot be combined with &#x60;headless&#x3D;true&#x60; or &#x60;signup&#x3D;hosted&#x60; (400 &#x60;INVALID_FIELD_VALUE&#x60;). - The platform&#39;s authorization screen still names the Zernio app.  Recommended. When left out, the screen is shown if the workspace saved it as on by default (&#x60;PUT /v1/connect/welcome-screen&#x60;), except with &#x60;headless&#x3D;true&#x60; or &#x60;signup&#x3D;hosted&#x60;. Pass &#x60;false&#x60; to skip it.  Branding you leave out of the call comes from those saved settings, and a &#x60;welcomeTheme&#x60; you send is merged key by key over the saved theme. | [optional] |
| **welcome_theme** | **string**| Welcome screen only (&#x60;welcome&#x3D;true&#x60;). A URL-encoded JSON object that restyles and rewords the screen. All keys are optional.  - **Copy**: &#x60;heading&#x60; (up to 120 characters); &#x60;trustLine&#x60;, &#x60;consentLine&#x60; and &#x60;statusLine&#x60; (up to 200 each, &#x60;statusLine&#x60; being the line above the button); &#x60;buttonLabel&#x60; (up to 30, the label of the link the button becomes if the redirect stalls). - **Closing page** (shown when there is no &#x60;redirect_url&#x60;): &#x60;successHeading&#x60; and &#x60;errorHeading&#x60; (up to 120), &#x60;successBody&#x60; and &#x60;errorBody&#x60; (up to 200). All copy may contain the placeholders &#x60;{brand}&#x60; and &#x60;{platform}&#x60;. - **Colors**: &#x60;primaryColor&#x60; (the button), &#x60;accentColor&#x60; (the header gradient, built as a scale of that colour, and the icons), &#x60;pageColor&#x60;, &#x60;cardColor&#x60; and &#x60;textColor&#x60;, all as &#x60;#RRGGBB&#x60;. - **Style**: &#x60;cornerRadius&#x60; as an integer from 0 to 24 (pixels); &#x60;font&#x60; as &#x60;sans&#x60;, &#x60;serif&#x60; or &#x60;mono&#x60;; &#x60;bannerStyle&#x60; as &#x60;waves&#x60; (default, halftone waves in &#x60;accentColor&#x60;), &#x60;solid&#x60; (a flat tint of &#x60;accentColor&#x60;) or &#x60;plain&#x60; (no banner fill); &#x60;halftone&#x60;, the former default, is still accepted and shows as &#x60;waves&#x60;. - **Icons**: &#x60;trustLineIcon&#x60; (default &#x60;shield&#x60;) and &#x60;consentLineIcon&#x60; (default &#x60;user&#x60;), each one of &#x60;shield&#x60;, &#x60;lock&#x60;, &#x60;link&#x60;, &#x60;check&#x60;, &#x60;user&#x60;, &#x60;sparkles&#x60; or &#x60;none&#x60;. - **Visibility**: &#x60;hide&#x60;, an array of any of &#x60;heading&#x60;, &#x60;trustLine&#x60;, &#x60;consentLine&#x60;, &#x60;statusLine&#x60;, &#x60;successBody&#x60; and &#x60;errorBody&#x60;, removes those lines from the screens. - **Links**: &#x60;termsUrl&#x60; and &#x60;privacyUrl&#x60; (https, up to 2048 characters) add small Terms and Privacy links at the bottom of every hosted screen.  A &#x60;primaryColor&#x60; here wins over the &#x60;primaryColor&#x60; parameter. Unknown keys, invalid JSON or an invalid value are a 400 &#x60;INVALID_FIELD_VALUE&#x60;. Rejected when the welcome screen is not shown.  Example: &#x60;{\&quot;heading\&quot;:\&quot;Link your {platform} to {brand}\&quot;,\&quot;cardColor\&quot;:\&quot;#FFF7ED\&quot;,\&quot;cornerRadius\&quot;:12}&#x60;. | [optional] |
| **logo_url** | **string**| Welcome screen only (&#x60;welcome&#x3D;true&#x60;): https URL of your logo, shown in a square tile, so use a square image. Without it the tile shows the first letter of &#x60;brandName&#x60;, or the Zernio mark when there is no &#x60;brandName&#x60; either. Rejected with 400 &#x60;INVALID_FIELD_VALUE&#x60; when the welcome screen is not shown. | [optional] |
| **language** | **string**| Hosted signup page only (&#x60;signup&#x3D;hosted&#x60;, WhatsApp): language of the page and its follow-along guide. Explainer videos stay in English. Default &#x60;en&#x60;. Rejected without &#x60;signup&#x3D;hosted&#x60;. | [optional] |
| **handoff** | **bool**| Let the user finish on their phone. When &#x60;true&#x60;, the response also carries &#x60;handoff&#x60;. Show &#x60;handoff.url&#x60; as a QR code in your app (any QR library); the user scans it and the welcome screen opens on the phone, already carrying this connect.  They log in to the platform there without signing in to anything else. The phone ends on a Zernio result screen telling them to go back to their computer.  - Learn the outcome by polling &#x60;GET /v1/connect/handoffs/{handoffId}&#x60; (every 2 to 5 seconds is fine) or from the &#x60;account.connected&#x60; webhook. - Shows the welcome screen with your branding parameters or saved settings. - Cannot be combined with &#x60;welcome&#x3D;false&#x60;, &#x60;headless&#x3D;true&#x60;, &#x60;signup&#x60;, &#x60;redirect&#x3D;true&#x60; or &#x60;redirect_url&#x60; (400 &#x60;INVALID_FIELD_VALUE&#x60;). - &#x60;handoff.url&#x60; works for 30 minutes. - When the account is re-enabled straight away, the response carries &#x60;account&#x60; instead, as without &#x60;handoff&#x60;. | [optional] [default to false] |

### Return type

[**\Zernio\Model\GetConnectUrl200Response**](../Model/GetConnectUrl200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getConnectWelcomeScreen()`

```php
getConnectWelcomeScreen(): \Zernio\Model\ConnectWelcomeScreen
```

Get the saved welcome screen

The workspace's saved welcome screen settings, shared by the whole team. With `showByDefault` on, every `GET /v1/connect/{platform}` made with your API key shows the welcome screen before the platform's authorization screen, without `welcome=true` or any branding parameter. Connects started from the Zernio dashboard always show it, with this branding when saved.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->getConnectWelcomeScreen();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getConnectWelcomeScreen: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Zernio\Model\ConnectWelcomeScreen**](../Model/ConnectWelcomeScreen.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getEmailConnectUrl()`

```php
getEmailConnectUrl($profile_id, $redirect_url, $email, $name, $reconnect_account_id): \Zernio\Model\GetEmailConnectUrl200Response
```

Get a hosted link to connect any mailbox

One link for any address. The page asks for the email first, sends Gmail, Google Workspace, Outlook.com and Microsoft 365 (found by domain or MX) to their OAuth connect, and every other mailbox to IMAP with the provider's app-password steps. Valid for one hour.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string
$redirect_url = 'redirect_url_example'; // string | Where the page sends the user afterwards, with status, accountId, platform and email (or status=error and error).
$email = 'email_example'; // string | Prefills the address and skips the first screen.
$name = 'name_example'; // string | Display name for sent mail; the page asks for it when absent.
$reconnect_account_id = 'reconnect_account_id_example'; // string | An IMAP, Google or Microsoft account on this profile to reconnect; its accountId stays the same. IMAP asks only for the new password. Google and Microsoft open that provider's sign-in with the address as the hint and the held areas asked again. Other platforms answer 400, unknown ids 404.

try {
    $result = $apiInstance->getEmailConnectUrl($profile_id, $redirect_url, $email, $name, $reconnect_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getEmailConnectUrl: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**|  | |
| **redirect_url** | **string**| Where the page sends the user afterwards, with status, accountId, platform and email (or status&#x3D;error and error). | [optional] |
| **email** | **string**| Prefills the address and skips the first screen. | [optional] |
| **name** | **string**| Display name for sent mail; the page asks for it when absent. | [optional] |
| **reconnect_account_id** | **string**| An IMAP, Google or Microsoft account on this profile to reconnect; its accountId stays the same. IMAP asks only for the new password. Google and Microsoft open that provider&#39;s sign-in with the address as the hint and the held areas asked again. Other platforms answer 400, unknown ids 404. | [optional] |

### Return type

[**\Zernio\Model\GetEmailConnectUrl200Response**](../Model/GetEmailConnectUrl200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getFacebookPages()`

```php
getFacebookPages($account_id, $refresh): \Zernio\Model\GetFacebookPages200Response
```

List Facebook pages

Returns all Facebook Pages the connected account has access to, including the currently selected Page and the Instagram professional account linked to each Page.  Works on `facebook` accounts and on `metaads` accounts (classic and Facebook Login for Business connections).  - Business-login `metaads` connection: `selectedPageId` is the default Page ads run as, and every listed Page can be passed as `pageId` on POST /v1/ads/create. - Classic `metaads` connection: there is no default Page, so `selectedPageId` is null.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$refresh = True; // bool | When true, bypasses the page cache and fetches fresh pages from Meta. Rate-limited server-side to 1 refresh per 60s. Pages no longer accessible to the connected account will be removed from the list on refresh.

try {
    $result = $apiInstance->getFacebookPages($account_id, $refresh);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getFacebookPages: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **refresh** | **bool**| When true, bypasses the page cache and fetches fresh pages from Meta. Rate-limited server-side to 1 refresh per 60s. Pages no longer accessible to the connected account will be removed from the list on refresh. | [optional] |

### Return type

[**\Zernio\Model\GetFacebookPages200Response**](../Model/GetFacebookPages200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getGmbLocations()`

```php
getGmbLocations($account_id, $search, $filter, $limit): \Zernio\Model\GetGmbLocations200Response
```

List Google Business Profile locations

Returns Google Business Profile locations the connected account can access, plus the currently selected location.  The list is bounded (see hasMore). For accounts that own many locations:  - use the search or filter query params to find a specific one instead of loading them all; - or raise limit to enumerate an account with more than 100 locations.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$search = 'search_example'; // string | Free-text search on the business name, applied server-side by Google. Use for accounts with many locations.
$filter = 'filter_example'; // string | Raw Google Business Information API filter expression (advanced; takes precedence over search), e.g. storeCode=\"LH279411\".
$limit = 100; // int | Max locations to return (default 100, max 500). Raise it to enumerate an account with more than 100 locations; for accounts with thousands, use search/filter instead.

try {
    $result = $apiInstance->getGmbLocations($account_id, $search, $filter, $limit);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getGmbLocations: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **search** | **string**| Free-text search on the business name, applied server-side by Google. Use for accounts with many locations. | [optional] |
| **filter** | **string**| Raw Google Business Information API filter expression (advanced; takes precedence over search), e.g. storeCode&#x3D;\&quot;LH279411\&quot;. | [optional] |
| **limit** | **int**| Max locations to return (default 100, max 500). Raise it to enumerate an account with more than 100 locations; for accounts with thousands, use search/filter instead. | [optional] [default to 100] |

### Return type

[**\Zernio\Model\GetGmbLocations200Response**](../Model/GetGmbLocations200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getGohighlevelConnectUrl()`

```php
getGohighlevelConnectUrl($profile_id, $redirect_url, $reconnect_account_id): \Zernio\Model\GetGohighlevelConnectUrl200Response
```

Get LeadConnector OAuth connect URL

Initiates OAuth (authorization code, no PKCE) for the Zernio LeadConnector Marketplace app. Each LeadConnector sub-account (location) becomes one connected account with `platform: gohighlevel`. An agency that installs the app across its sub-accounts gets one connected account per installed sub-account.  ### Flow  1. Redirect the user to `authUrl` (LeadConnector's install screen). 2. After the install, LeadConnector returns the browser to Zernio's callback. 3. Zernio redirects to `redirect_url` (or the dashboard when omitted).  On success the redirect carries `connected=gohighlevel`, `profileId` and `accountId`. On failure it carries `error` (`gohighlevel_access_denied`, `gohighlevel_invalid_state` or `gohighlevel_connection_failed`), `platform=gohighlevel` and `error_message`.  Reconnecting the same sub-account on the same profile updates the stored connection in place and keeps its settings.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: connectToken
$config = Zernio\Configuration::getDefaultConfiguration()->setApiKey('X-Connect-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = Zernio\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Connect-Token', 'Bearer');

// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string | Your Zernio profile ID (get from /v1/profiles).
$redirect_url = 'redirect_url_example'; // string | Custom redirect after connection. Must be an absolute http(s) URL or custom app scheme such as `myapp://callback`; relative and unsafe URLs return 400.
$reconnect_account_id = 'reconnect_account_id_example'; // string | The LeadConnector location connection being reconnected. In a workspace with no billing set up, the connect is allowed only when it returns to that same location.

try {
    $result = $apiInstance->getGohighlevelConnectUrl($profile_id, $redirect_url, $reconnect_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getGohighlevelConnectUrl: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**| Your Zernio profile ID (get from /v1/profiles). | |
| **redirect_url** | **string**| Custom redirect after connection. Must be an absolute http(s) URL or custom app scheme such as &#x60;myapp://callback&#x60;; relative and unsafe URLs return 400. | [optional] |
| **reconnect_account_id** | **string**| The LeadConnector location connection being reconnected. In a workspace with no billing set up, the connect is allowed only when it returns to that same location. | [optional] |

### Return type

[**\Zernio\Model\GetGohighlevelConnectUrl200Response**](../Model/GetGohighlevelConnectUrl200Response.md)

### Authorization

[connectToken](../../README.md#connectToken), [bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getGoogleAnalyticsConnectUrl()`

```php
getGoogleAnalyticsConnectUrl($profile_id, $redirect_url, $reconnect_account_id, $welcome, $brand_name, $logo_url, $primary_color, $welcome_theme): \Zernio\Model\GetGoogleAnalyticsConnectUrl200Response
```

Get Google Analytics OAuth connect URL

Starts OAuth for Google Analytics (GA4). Each connected GA4 property becomes its own account with platform `googleanalytics`; it reads reports and does not post.  Requested scope: `https://www.googleapis.com/auth/analytics.readonly`.  ### Flow  Redirect the user to `authUrl`.  - **One readable property:** Zernio connects it and redirects to `redirect_url` (or the dashboard) with `connected=googleanalytics`, `profileId`, `accountId` and `username` (the property name). - **Several properties:** the user first picks one on a Zernio-hosted page, which then redirects the same way.  ### Your own property picker  Add `headless=true` to `redirect_url`. Zernio then redirects there with `step=select_property`, `profileId`, `platform=googleanalytics` and a `pendingDataToken` for `GET /v1/connect/googleanalytics/properties` and `POST /v1/connect/googleanalytics/select-property`.  ### Errors  On failure the redirect carries `error`, `platform=googleanalytics` and `error_message`. Errors include:  - `googleanalytics_scope_missing`: the user unticked Analytics access. - `googleanalytics_no_properties`

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: connectToken
$config = Zernio\Configuration::getDefaultConfiguration()->setApiKey('X-Connect-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = Zernio\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Connect-Token', 'Bearer');

// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string | Your Zernio profile ID (get from /v1/profiles).
$redirect_url = 'redirect_url_example'; // string | Custom redirect after connection. Must be an absolute http(s) URL or custom app scheme such as `myapp://callback`; relative and unsafe URLs return 400.
$reconnect_account_id = 'reconnect_account_id_example'; // string | Zernio account ID of the Google Analytics account being reconnected. Picking a different property then fails instead of adding a second account.
$welcome = True; // bool | When `true`, `authUrl` opens on the Zernio-hosted welcome screen with your brand, as on GET /v1/connect/{platform}, naming Google Analytics.  - With no `redirect_url`, the flow ends on the branded result page instead of the Zernio dashboard. - When left out, the screen shows if the workspace saved it as on by default (`PUT /v1/connect/welcome-screen`). Pass `false` to skip it. - Cannot be combined with `headless=true` in `redirect_url` (400 `INVALID_FIELD_VALUE`).
$brand_name = 'brand_name_example'; // string | Welcome screen only: your product name in its heading. Same rules as on GET /v1/connect/{platform}.
$logo_url = 'logo_url_example'; // string | Welcome screen only: https URL of your square logo. Rejected with 400 `INVALID_FIELD_VALUE` when the welcome screen is not shown.
$primary_color = 'primary_color_example'; // string | Welcome screen only: hex colour (`#RRGGBB`) of its button.
$welcome_theme = 'welcome_theme_example'; // string | Welcome screen only: a URL-encoded JSON object restyling and rewording the welcome screen and the result page, with the keys documented on GET /v1/connect/{platform}. Rejected when the welcome screen is not shown.

try {
    $result = $apiInstance->getGoogleAnalyticsConnectUrl($profile_id, $redirect_url, $reconnect_account_id, $welcome, $brand_name, $logo_url, $primary_color, $welcome_theme);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getGoogleAnalyticsConnectUrl: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**| Your Zernio profile ID (get from /v1/profiles). | |
| **redirect_url** | **string**| Custom redirect after connection. Must be an absolute http(s) URL or custom app scheme such as &#x60;myapp://callback&#x60;; relative and unsafe URLs return 400. | [optional] |
| **reconnect_account_id** | **string**| Zernio account ID of the Google Analytics account being reconnected. Picking a different property then fails instead of adding a second account. | [optional] |
| **welcome** | **bool**| When &#x60;true&#x60;, &#x60;authUrl&#x60; opens on the Zernio-hosted welcome screen with your brand, as on GET /v1/connect/{platform}, naming Google Analytics.  - With no &#x60;redirect_url&#x60;, the flow ends on the branded result page instead of the Zernio dashboard. - When left out, the screen shows if the workspace saved it as on by default (&#x60;PUT /v1/connect/welcome-screen&#x60;). Pass &#x60;false&#x60; to skip it. - Cannot be combined with &#x60;headless&#x3D;true&#x60; in &#x60;redirect_url&#x60; (400 &#x60;INVALID_FIELD_VALUE&#x60;). | [optional] |
| **brand_name** | **string**| Welcome screen only: your product name in its heading. Same rules as on GET /v1/connect/{platform}. | [optional] |
| **logo_url** | **string**| Welcome screen only: https URL of your square logo. Rejected with 400 &#x60;INVALID_FIELD_VALUE&#x60; when the welcome screen is not shown. | [optional] |
| **primary_color** | **string**| Welcome screen only: hex colour (&#x60;#RRGGBB&#x60;) of its button. | [optional] |
| **welcome_theme** | **string**| Welcome screen only: a URL-encoded JSON object restyling and rewording the welcome screen and the result page, with the keys documented on GET /v1/connect/{platform}. Rejected when the welcome screen is not shown. | [optional] |

### Return type

[**\Zernio\Model\GetGoogleAnalyticsConnectUrl200Response**](../Model/GetGoogleAnalyticsConnectUrl200Response.md)

### Authorization

[connectToken](../../README.md#connectToken), [bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getGoogleSearchConsoleConnectUrl()`

```php
getGoogleSearchConsoleConnectUrl($profile_id, $redirect_url, $reconnect_account_id, $welcome, $brand_name, $logo_url, $primary_color, $welcome_theme): \Zernio\Model\GetGoogleAnalyticsConnectUrl200Response
```

Get Google Search Console OAuth connect URL

Starts OAuth for Google Search Console. Each connected site becomes its own account with platform `googlesearchconsole`; it reads Google Search data and does not post.  Requested scope: `https://www.googleapis.com/auth/webmasters.readonly`.  ### Flow  Redirect the user to `authUrl`.  - **One verified site:** Zernio connects it and redirects to `redirect_url` (or the dashboard) with `connected=googlesearchconsole`, `profileId`, `accountId` and `username` (the site, such as `acme.com`). - **Several sites:** the user first picks one on a Zernio-hosted page, which then redirects the same way.  ### Your own site picker  Add `headless=true` to `redirect_url`. Zernio then redirects there with `step=select_site`, `profileId`, `platform=googlesearchconsole` and a `pendingDataToken` for `GET /v1/connect/googlesearchconsole/sites` and `POST /v1/connect/googlesearchconsole/select-site`.  ### Errors  On failure the redirect carries `error`, `platform=googlesearchconsole` and `error_message`. Errors include:  - `googlesearchconsole_scope_missing`: the user unticked Search Console access. - `googlesearchconsole_no_sites`: the Google account has no verified Search Console site. - `googlesearchconsole_no_refresh_token`: Google returned no refresh token; connect again.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: connectToken
$config = Zernio\Configuration::getDefaultConfiguration()->setApiKey('X-Connect-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = Zernio\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Connect-Token', 'Bearer');

// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string | Your Zernio profile ID (get from /v1/profiles).
$redirect_url = 'redirect_url_example'; // string | Custom redirect after connection. Must be an absolute http(s) URL or custom app scheme such as `myapp://callback`; relative and unsafe URLs return 400.
$reconnect_account_id = 'reconnect_account_id_example'; // string | Zernio account ID of the Google Search Console account being reconnected. Picking a different site then fails instead of adding a second account.
$welcome = True; // bool | When `true`, `authUrl` opens on the Zernio-hosted welcome screen with your brand, as on GET /v1/connect/{platform}, naming Google Search Console.  - With no `redirect_url`, the flow ends on the branded result page instead of the Zernio dashboard. - When left out, the screen shows if the workspace saved it as on by default (`PUT /v1/connect/welcome-screen`). Pass `false` to skip it. - Cannot be combined with `headless=true` in `redirect_url` (400 `INVALID_FIELD_VALUE`).
$brand_name = 'brand_name_example'; // string | Welcome screen only: your product name in its heading. Same rules as on GET /v1/connect/{platform}.
$logo_url = 'logo_url_example'; // string | Welcome screen only: https URL of your square logo. Rejected with 400 `INVALID_FIELD_VALUE` when the welcome screen is not shown.
$primary_color = 'primary_color_example'; // string | Welcome screen only: hex colour (`#RRGGBB`) of its button.
$welcome_theme = 'welcome_theme_example'; // string | Welcome screen only: a URL-encoded JSON object restyling and rewording the welcome screen and the result page, with the keys documented on GET /v1/connect/{platform}. Rejected when the welcome screen is not shown.

try {
    $result = $apiInstance->getGoogleSearchConsoleConnectUrl($profile_id, $redirect_url, $reconnect_account_id, $welcome, $brand_name, $logo_url, $primary_color, $welcome_theme);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getGoogleSearchConsoleConnectUrl: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**| Your Zernio profile ID (get from /v1/profiles). | |
| **redirect_url** | **string**| Custom redirect after connection. Must be an absolute http(s) URL or custom app scheme such as &#x60;myapp://callback&#x60;; relative and unsafe URLs return 400. | [optional] |
| **reconnect_account_id** | **string**| Zernio account ID of the Google Search Console account being reconnected. Picking a different site then fails instead of adding a second account. | [optional] |
| **welcome** | **bool**| When &#x60;true&#x60;, &#x60;authUrl&#x60; opens on the Zernio-hosted welcome screen with your brand, as on GET /v1/connect/{platform}, naming Google Search Console.  - With no &#x60;redirect_url&#x60;, the flow ends on the branded result page instead of the Zernio dashboard. - When left out, the screen shows if the workspace saved it as on by default (&#x60;PUT /v1/connect/welcome-screen&#x60;). Pass &#x60;false&#x60; to skip it. - Cannot be combined with &#x60;headless&#x3D;true&#x60; in &#x60;redirect_url&#x60; (400 &#x60;INVALID_FIELD_VALUE&#x60;). | [optional] |
| **brand_name** | **string**| Welcome screen only: your product name in its heading. Same rules as on GET /v1/connect/{platform}. | [optional] |
| **logo_url** | **string**| Welcome screen only: https URL of your square logo. Rejected with 400 &#x60;INVALID_FIELD_VALUE&#x60; when the welcome screen is not shown. | [optional] |
| **primary_color** | **string**| Welcome screen only: hex colour (&#x60;#RRGGBB&#x60;) of its button. | [optional] |
| **welcome_theme** | **string**| Welcome screen only: a URL-encoded JSON object restyling and rewording the welcome screen and the result page, with the keys documented on GET /v1/connect/{platform}. Rejected when the welcome screen is not shown. | [optional] |

### Return type

[**\Zernio\Model\GetGoogleAnalyticsConnectUrl200Response**](../Model/GetGoogleAnalyticsConnectUrl200Response.md)

### Authorization

[connectToken](../../README.md#connectToken), [bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getHubSpotConnectUrl()`

```php
getHubSpotConnectUrl($profile_id, $redirect_url, $reconnect_account_id): \Zernio\Model\GetHubSpotConnectUrl200Response
```

Get HubSpot OAuth connect URL

Initiates OAuth for a HubSpot portal. HubSpot is a connect-only CRM platform: the connected account does not post, read analytics or run ads.  One HubSpot portal can be connected per profile. Connecting a different portal to a profile that already has one redirects with `error=hubspot_profile_has_portal`.  ### Flow  1. Redirect the user to `authUrl`. 2. After authorization, HubSpot returns the browser to Zernio's internal callback. 3. Zernio redirects to `redirect_url` (or the dashboard when omitted).  On success the redirect carries `connected=hubspot`, `profileId`, `accountId` and `username` (the portal domain). On failure it carries `error`, `platform=hubspot` and `error_message`.  Reconnecting the same portal and profile updates the stored connection in place and keeps its settings.  Requested scopes: `oauth`, `crm.objects.contacts.read`, `crm.objects.contacts.write`. Optional: `crm.objects.deals.read` (deals in ad results), `automation` (the Send WhatsApp template workflow action), `crm.objects.deals.write` and `crm.objects.owners.read` (the CRM API). A portal connected before an optional scope existed reconnects to grant it.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: connectToken
$config = Zernio\Configuration::getDefaultConfiguration()->setApiKey('X-Connect-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = Zernio\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Connect-Token', 'Bearer');

// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string | Your Zernio profile ID (get from /v1/profiles).
$redirect_url = 'redirect_url_example'; // string | Custom redirect after connection. Must be an absolute http(s) URL or custom app scheme such as `myapp://callback`; relative and unsafe URLs return 400.
$reconnect_account_id = 'reconnect_account_id_example'; // string | The HubSpot portal connection being reconnected. In a workspace with no billing set up, the connect is allowed only when it returns to that same portal.

try {
    $result = $apiInstance->getHubSpotConnectUrl($profile_id, $redirect_url, $reconnect_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getHubSpotConnectUrl: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**| Your Zernio profile ID (get from /v1/profiles). | |
| **redirect_url** | **string**| Custom redirect after connection. Must be an absolute http(s) URL or custom app scheme such as &#x60;myapp://callback&#x60;; relative and unsafe URLs return 400. | [optional] |
| **reconnect_account_id** | **string**| The HubSpot portal connection being reconnected. In a workspace with no billing set up, the connect is allowed only when it returns to that same portal. | [optional] |

### Return type

[**\Zernio\Model\GetHubSpotConnectUrl200Response**](../Model/GetHubSpotConnectUrl200Response.md)

### Authorization

[connectToken](../../README.md#connectToken), [bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getLinkedInOrganizations()`

```php
getLinkedInOrganizations($account_id): \Zernio\Model\GetLinkedInOrganizations200Response
```

List LinkedIn orgs

Returns LinkedIn organizations (company pages) the connected account has admin access to.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $result = $apiInstance->getLinkedInOrganizations($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getLinkedInOrganizations: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

### Return type

[**\Zernio\Model\GetLinkedInOrganizations200Response**](../Model/GetLinkedInOrganizations200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getOAuthApp()`

```php
getOAuthApp($app_id): \Zernio\Model\CreateOAuthApp201Response
```

Get an OAuth app

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$app_id = 'app_id_example'; // string

try {
    $result = $apiInstance->getOAuthApp($app_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getOAuthApp: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **app_id** | **string**|  | |

### Return type

[**\Zernio\Model\CreateOAuthApp201Response**](../Model/CreateOAuthApp201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getOrgConnection()`

```php
getOrgConnection($org_connection_id): \Zernio\Model\CreateGoogleOrgConnection201Response
```

Get an organization connection

One organization connection with its status and setup instructions.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$org_connection_id = 'org_connection_id_example'; // string

try {
    $result = $apiInstance->getOrgConnection($org_connection_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getOrgConnection: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **org_connection_id** | **string**|  | |

### Return type

[**\Zernio\Model\CreateGoogleOrgConnection201Response**](../Model/CreateGoogleOrgConnection201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getPageWebhookSubscription()`

```php
getPageWebhookSubscription($account_id): \Zernio\Model\GetPageWebhookSubscription200Response
```

Read an account's webhook subscription

Returns the webhook fields Zernio's app is subscribed to on the connected Page, read live from Meta. Use it to confirm `leadgen` is present: a Page missing it keeps delivering every other event while lead ads stop arriving, with nothing to indicate it.  For an Instagram account connected through Instagram Login it returns the subscription record (`subscriptionId`) and the webhook fields Meta did not subscribe (`missingFields`). An Instagram account connected through Facebook Login returns 409: its webhooks ride the Facebook Page subscription.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $result = $apiInstance->getPageWebhookSubscription($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getPageWebhookSubscription: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

### Return type

[**\Zernio\Model\GetPageWebhookSubscription200Response**](../Model/GetPageWebhookSubscription200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getPendingOAuthData()`

```php
getPendingOAuthData($token): \Zernio\Model\GetPendingOAuthData200Response
```

Get pending OAuth data

Fetch pending OAuth data for headless mode using the pendingDataToken from the redirect URL. No authentication required.  ### Scope  This endpoint is used where the selection list is too large to fit in URL params:  - LinkedIn organizations - Google Business Profile locations - Slack channels - Snapchat profiles - Pinterest boards  The redirect carries a `pendingDataToken` instead of the full payload. The response includes the corresponding selection array (e.g. `boards` for Pinterest).  For LinkedIn, add `pendingDataOnly=true` to your `redirect_url` to keep `tempToken`, `userProfile` and `organizations` out of the redirect: it then carries only `pendingDataToken`, and this endpoint returns `tempToken`, `refreshToken`, `userProfile` and `organizations` for POST /v1/connect/linkedin/select-organization. Other platforms ignore it.  WhatsApp, Facebook and other platforms pass selection state directly via URL query params on the redirect (`profileId`, `tempToken`, `step`), and no pending record is created. So this endpoint will return 404 for those flows. Use the platform-specific selection endpoint instead (e.g. `/v1/connect/whatsapp/select-phone-number`).  ### Token lifetime  Reading the token does not consume it, so this fetch is repeatable until the token expires 1 hour after issuance.  Completing the platform selection deletes the pending record, so the token stops working from then on.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$token = 'token_example'; // string | The pending data token from the OAuth redirect URL (pendingDataToken parameter)

try {
    $result = $apiInstance->getPendingOAuthData($token);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getPendingOAuthData: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **token** | **string**| The pending data token from the OAuth redirect URL (pendingDataToken parameter) | |

### Return type

[**\Zernio\Model\GetPendingOAuthData200Response**](../Model/GetPendingOAuthData200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getPinterestBoards()`

```php
getPinterestBoards($account_id): \Zernio\Model\GetPinterestBoards200Response
```

List Pinterest boards

Returns the boards available for a connected Pinterest account. Use this to get a board ID when creating a Pinterest post.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $result = $apiInstance->getPinterestBoards($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getPinterestBoards: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

### Return type

[**\Zernio\Model\GetPinterestBoards200Response**](../Model/GetPinterestBoards200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getRedditFlairs()`

```php
getRedditFlairs($account_id, $subreddit): \Zernio\Model\GetRedditFlairs200Response
```

List subreddit flairs

Temporarily unavailable: Reddit has blocked third-party apps from its API, so this endpoint returns 503 `PLATFORM_DISABLED` until Reddit restores access. Reddit Ads is not affected.  Returns available post flairs for a subreddit. Some subreddits require a flair when posting.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$subreddit = 'subreddit_example'; // string | Subreddit name (without \"r/\" prefix) to fetch flairs for

try {
    $result = $apiInstance->getRedditFlairs($account_id, $subreddit);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getRedditFlairs: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **subreddit** | **string**| Subreddit name (without \&quot;r/\&quot; prefix) to fetch flairs for | |

### Return type

[**\Zernio\Model\GetRedditFlairs200Response**](../Model/GetRedditFlairs200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getRedditSubreddits()`

```php
getRedditSubreddits($account_id): \Zernio\Model\GetRedditSubreddits200Response
```

List Reddit subreddits

Temporarily unavailable: Reddit has blocked third-party apps from its API, so this endpoint returns 503 `PLATFORM_DISABLED` until Reddit restores access. Reddit Ads is not affected.  Returns the subreddits the connected Reddit account can post to. Use this to get a subreddit name when creating a Reddit post.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $result = $apiInstance->getRedditSubreddits($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getRedditSubreddits: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

### Return type

[**\Zernio\Model\GetRedditSubreddits200Response**](../Model/GetRedditSubreddits200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getSalesforceConnectUrl()`

```php
getSalesforceConnectUrl($profile_id, $environment, $redirect_url, $reconnect_account_id): \Zernio\Model\GetSalesforceConnectUrl200Response
```

Get Salesforce OAuth connect URL

Initiates OAuth (authorization code with PKCE) for a Salesforce org. Salesforce is a connect-only CRM platform: inbox contacts are matched to Contacts and Leads, and each day of conversation is logged as a Task.  The org must have the Zernio Salesforce package installed first: it carries the app Salesforce authorizes. Production orgs install it from `https://login.salesforce.com/packaging/installPackage.apexp?p0=04tfj000000llzZAAQ`, sandboxes from the same path on `test.salesforce.com`. Without it the redirect carries `error=salesforce_package_not_installed`.  One Salesforce org can be connected per profile. Connecting a different org to a profile that already has one redirects with `error=salesforce_profile_has_org`.  ### Flow  1. Redirect the user to `authUrl`. 2. After authorization, Salesforce returns the browser to Zernio's internal callback. 3. Zernio redirects to `redirect_url` (or the dashboard when omitted).  On success the redirect carries `connected=salesforce`, `profileId`, `accountId` and `username`. On failure it carries `error`, `platform=salesforce` and `error_message`.  Reconnecting the same org and profile updates the stored connection in place and keeps its settings.  Requested scopes: `api`, `refresh_token`, `id`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: connectToken
$config = Zernio\Configuration::getDefaultConfiguration()->setApiKey('X-Connect-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = Zernio\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Connect-Token', 'Bearer');

// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string | Your Zernio profile ID (get from /v1/profiles).
$environment = 'production'; // string | Sign in at login.salesforce.com (`production`, also Developer Edition orgs) or test.salesforce.com (`sandbox`).
$redirect_url = 'redirect_url_example'; // string | Custom redirect after connection. Must be an absolute http(s) URL or custom app scheme such as `myapp://callback`; relative and unsafe URLs return 400.
$reconnect_account_id = 'reconnect_account_id_example'; // string | The Salesforce org connection being reconnected. In a workspace with no billing set up, the connect is allowed only when it returns to that same org.

try {
    $result = $apiInstance->getSalesforceConnectUrl($profile_id, $environment, $redirect_url, $reconnect_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getSalesforceConnectUrl: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**| Your Zernio profile ID (get from /v1/profiles). | |
| **environment** | **string**| Sign in at login.salesforce.com (&#x60;production&#x60;, also Developer Edition orgs) or test.salesforce.com (&#x60;sandbox&#x60;). | [optional] [default to &#39;production&#39;] |
| **redirect_url** | **string**| Custom redirect after connection. Must be an absolute http(s) URL or custom app scheme such as &#x60;myapp://callback&#x60;; relative and unsafe URLs return 400. | [optional] |
| **reconnect_account_id** | **string**| The Salesforce org connection being reconnected. In a workspace with no billing set up, the connect is allowed only when it returns to that same org. | [optional] |

### Return type

[**\Zernio\Model\GetSalesforceConnectUrl200Response**](../Model/GetSalesforceConnectUrl200Response.md)

### Authorization

[connectToken](../../README.md#connectToken), [bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getShopifyConnectUrl()`

```php
getShopifyConnectUrl($profile_id, $shop, $redirect_url): \Zernio\Model\GetShopifyConnectUrl200Response
```

Get Shopify OAuth connect URL

Initiate the Shopify OAuth flow for a store. Returns an `authUrl` to redirect the merchant to.  Shopify is a connect-only platform: the connected account does not publish social posts. It powers the Blogs API (`/v1/accounts/{accountId}/blogs`) and the Products API (`/v1/accounts/{accountId}/products`).  ### Flow  1. Redirect the merchant to `authUrl`. 2. After they approve the install, Shopify redirects their browser to Zernio's callback, and the account is created on the profile (platform `shopify`). 3. The browser is redirected to `redirect_url` with `connected`, `profileId`, `accountId` and `username` (the store's myshopify.com domain) added, or to the Zernio dashboard when omitted.  The account is the store the merchant approved, which can differ from `shop`, so bind on `accountId`.  ### Scopes  Every install requests `read_content`, `write_content`, `read_products`, `write_products`, `write_pixels` and `read_customer_events`. The last two are only used by tracking pixels: connecting a store installs none, and an installed pixel receives storefront and checkout events. Reading customers and orders through the API needs separate optional scopes that the merchant approves later.  Connecting the same profile to a store again refreshes the stored token in place. This is how a store connected under an older grant picks up the product scopes (added 16 September 2026) or the pixel scopes (added 28 September 2026).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string | Your Zernio profile ID (get from /v1/profiles).
$shop = 'shop_example'; // string | The myshopify.com store domain to connect, e.g. `your-store.myshopify.com` (the bare `your-store` prefix is accepted too).
$redirect_url = 'redirect_url_example'; // string | Your custom redirect URL after connection completes. MUST be an absolute http(s) URL or a custom app scheme for mobile deeplinks (e.g. myapp://callback); a relative path is rejected with 400 INVALID_REDIRECT_URL. On failure an `error` query param is appended.

try {
    $result = $apiInstance->getShopifyConnectUrl($profile_id, $shop, $redirect_url);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getShopifyConnectUrl: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**| Your Zernio profile ID (get from /v1/profiles). | |
| **shop** | **string**| The myshopify.com store domain to connect, e.g. &#x60;your-store.myshopify.com&#x60; (the bare &#x60;your-store&#x60; prefix is accepted too). | |
| **redirect_url** | **string**| Your custom redirect URL after connection completes. MUST be an absolute http(s) URL or a custom app scheme for mobile deeplinks (e.g. myapp://callback); a relative path is rejected with 400 INVALID_REDIRECT_URL. On failure an &#x60;error&#x60; query param is appended. | [optional] |

### Return type

[**\Zernio\Model\GetShopifyConnectUrl200Response**](../Model/GetShopifyConnectUrl200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getStripeConnectUrl()`

```php
getStripeConnectUrl($profile_id, $redirect_url, $reconnect_account_id): \Zernio\Model\GetStripeConnectUrl200Response
```

Get Stripe connect URL

Initiates Stripe Connect OAuth for the customer's own Stripe account. Zernio only reads its payments. Stripe is a connect-only sales source: each paid charge becomes a `Purchase` event in `GET /v1/events` (source `stripe`), and refunds lower or retract it.  One Stripe account can be connected per profile. Connecting a different account to a profile that already has one redirects with `error=stripe_profile_has_account`.  ### Flow  1. Redirect the user to `authUrl`. 2. After authorization, Stripe returns the browser to Zernio's internal callback. 3. Zernio redirects to `redirect_url` (or the dashboard when omitted).  On success the redirect carries `connected=stripe`, `profileId`, `accountId` and `username` (the Stripe account name). On failure it carries `error`, `platform=stripe` and `error_message`.  To match a payment to the ad campaign behind it, set `zrn`, `gclid`, `fbclid` or `utm_*` keys (and optionally `landing_url`) in the metadata of the Checkout Session, PaymentIntent or subscription.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: connectToken
$config = Zernio\Configuration::getDefaultConfiguration()->setApiKey('X-Connect-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = Zernio\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Connect-Token', 'Bearer');

// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string | Your Zernio profile ID (get from /v1/profiles).
$redirect_url = 'redirect_url_example'; // string | Custom redirect after connection. Must be an absolute http(s) URL or custom app scheme such as `myapp://callback`; relative and unsafe URLs return 400.
$reconnect_account_id = 'reconnect_account_id_example'; // string | The Stripe connection being reconnected. The callback refuses to write to any other account.

try {
    $result = $apiInstance->getStripeConnectUrl($profile_id, $redirect_url, $reconnect_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getStripeConnectUrl: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**| Your Zernio profile ID (get from /v1/profiles). | |
| **redirect_url** | **string**| Custom redirect after connection. Must be an absolute http(s) URL or custom app scheme such as &#x60;myapp://callback&#x60;; relative and unsafe URLs return 400. | [optional] |
| **reconnect_account_id** | **string**| The Stripe connection being reconnected. The callback refuses to write to any other account. | [optional] |

### Return type

[**\Zernio\Model\GetStripeConnectUrl200Response**](../Model/GetStripeConnectUrl200Response.md)

### Authorization

[connectToken](../../README.md#connectToken), [bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getSubredditRules()`

```php
getSubredditRules($account_id, $subreddit): \Zernio\Model\GetSubredditRules200Response
```

Get subreddit rules

Temporarily unavailable: Reddit has blocked third-party apps from its API, so this endpoint returns 503 `PLATFORM_DISABLED` until Reddit restores access. Reddit Ads is not affected.  Returns a subreddit's posting rules plus Reddit's site-wide rules, so you can check them before submitting and avoid a removal.  Use this alongside `GET /v1/tools/validate/subreddit`, which only confirms that a subreddit exists and reports its basic posting settings.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ID of the Reddit account
$subreddit = webdev; // string | Subreddit name (without the \"r/\" prefix)

try {
    $result = $apiInstance->getSubredditRules($account_id, $subreddit);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getSubredditRules: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ID of the Reddit account | |
| **subreddit** | **string**| Subreddit name (without the \&quot;r/\&quot; prefix) | |

### Return type

[**\Zernio\Model\GetSubredditRules200Response**](../Model/GetSubredditRules200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getTelegramConnectStatus()`

```php
getTelegramConnectStatus($profile_id, $purpose): \Zernio\Model\GetTelegramConnectStatus200Response
```

Generate Telegram code

Generate an access code (valid 15 minutes) for connecting a Telegram channel or group. Add the bot as admin, then send the code + @yourchannel to the bot. Poll PATCH /v1/connect/telegram to check status.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string | The profile ID to connect the Telegram account to
$purpose = 'purpose_example'; // string | Connect the account for notifications only. Slack and Telegram only: `GET /v1/connect/{platform}` returns 400 for any other platform, and other platforms' own connect endpoints ignore it.  The account is free, receives Zernio notifications, and cannot publish. To publish with it, connect it again without `purpose`. If the chat is already connected for publishing, the bot refuses the code in the private chat and the code stays pending.

try {
    $result = $apiInstance->getTelegramConnectStatus($profile_id, $purpose);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getTelegramConnectStatus: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**| The profile ID to connect the Telegram account to | |
| **purpose** | **string**| Connect the account for notifications only. Slack and Telegram only: &#x60;GET /v1/connect/{platform}&#x60; returns 400 for any other platform, and other platforms&#39; own connect endpoints ignore it.  The account is free, receives Zernio notifications, and cannot publish. To publish with it, connect it again without &#x60;purpose&#x60;. If the chat is already connected for publishing, the bot refuses the code in the private chat and the code stays pending. | [optional] |

### Return type

[**\Zernio\Model\GetTelegramConnectStatus200Response**](../Model/GetTelegramConnectStatus200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getWebflowConnectUrl()`

```php
getWebflowConnectUrl($profile_id, $redirect_url, $reconnect_account_id): \Zernio\Model\GetWebflowConnectUrl200Response
```

Get Webflow OAuth URL

Returns Webflow's consent URL for the Zernio Webflow app.  ### Flow  1. The user picks exactly one site on Webflow's consent screen. 2. Webflow returns the browser to Zernio's internal callback, which connects that site. 3. Zernio redirects to `redirect_url` (or the dashboard when omitted).  Picking several sites connects none and redirects with `error=webflow_pick_one_site`.  ### Notes  - Connecting a site already connected with a site token upgrades the same account. - Only an OAuth connection can install tracking tags on the site (`installTrackingTagOnStore`); blogs work with either. - The token does not expire.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: connectToken
$config = Zernio\Configuration::getDefaultConfiguration()->setApiKey('X-Connect-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = Zernio\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Connect-Token', 'Bearer');

// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string | Your Zernio profile ID (get from /v1/profiles).
$redirect_url = 'redirect_url_example'; // string | Custom redirect after connection. Must be an absolute http(s) URL or custom app scheme such as `myapp://callback`; relative and unsafe URLs return 400.
$reconnect_account_id = 'reconnect_account_id_example'; // string | The Webflow site connection being reconnected. In a workspace with no billing set up, the connect is allowed only when it returns to that same site.

try {
    $result = $apiInstance->getWebflowConnectUrl($profile_id, $redirect_url, $reconnect_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getWebflowConnectUrl: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**| Your Zernio profile ID (get from /v1/profiles). | |
| **redirect_url** | **string**| Custom redirect after connection. Must be an absolute http(s) URL or custom app scheme such as &#x60;myapp://callback&#x60;; relative and unsafe URLs return 400. | [optional] |
| **reconnect_account_id** | **string**| The Webflow site connection being reconnected. In a workspace with no billing set up, the connect is allowed only when it returns to that same site. | [optional] |

### Return type

[**\Zernio\Model\GetWebflowConnectUrl200Response**](../Model/GetWebflowConnectUrl200Response.md)

### Authorization

[connectToken](../../README.md#connectToken), [bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getWechatConnectUrl()`

```php
getWechatConnectUrl($profile_id, $redirect_url, $reconnect_account_id): \Zernio\Model\GetWechatConnectUrl200Response
```

Get WeChat QR authorization URL

Connects a WeChat Official Account by QR code authorization through Zernio's WeChat Open Platform third-party platform. The account admin scans a QR code with WeChat and confirms; no AppSecret, IP whitelist or server configuration is needed, and messages reach Zernio as soon as the account is connected.  ### Flow  1. Redirect the user to `authUrl`. It is a Zernio page that sends the browser on to WeChat's authorization page (a QR code on desktop, a confirmation screen inside WeChat). Open it as a top-level navigation, not in an iframe. It stays valid for 30 minutes. 2. The admin scans the QR code with WeChat, picks the Official Account and confirms the permissions. 3. WeChat returns the browser to Zernio, which redirects to `redirect_url` (or the dashboard when omitted).  On success the redirect carries `connected=wechat`, `profileId`, `accountId` and `username`. On failure it carries `error` (`wechat_access_denied`, `wechat_invalid_state` or `wechat_connection_failed`), `platform=wechat` and `error_message`.  Reconnecting the same Official Account on the same profile updates the stored connection in place. An account connected with POST /v1/connect/wechat/credentials switches to the authorization when reconnected this way.  While this flow is rolling out it answers 403 `platform_not_available_yet` for most callers; use POST /v1/connect/wechat/credentials then.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: connectToken
$config = Zernio\Configuration::getDefaultConfiguration()->setApiKey('X-Connect-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = Zernio\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Connect-Token', 'Bearer');

// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string | Your Zernio profile ID (get from /v1/profiles).
$redirect_url = 'redirect_url_example'; // string | Custom redirect after connection. Must be an absolute http(s) URL or custom app scheme such as `myapp://callback`; relative and unsafe URLs return 400.
$reconnect_account_id = 'reconnect_account_id_example'; // string | The WeChat account being reconnected. In a workspace with no billing set up, the connect is allowed only when it returns to that same Official Account.

try {
    $result = $apiInstance->getWechatConnectUrl($profile_id, $redirect_url, $reconnect_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getWechatConnectUrl: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**| Your Zernio profile ID (get from /v1/profiles). | |
| **redirect_url** | **string**| Custom redirect after connection. Must be an absolute http(s) URL or custom app scheme such as &#x60;myapp://callback&#x60;; relative and unsafe URLs return 400. | [optional] |
| **reconnect_account_id** | **string**| The WeChat account being reconnected. In a workspace with no billing set up, the connect is allowed only when it returns to that same Official Account. | [optional] |

### Return type

[**\Zernio\Model\GetWechatConnectUrl200Response**](../Model/GetWechatConnectUrl200Response.md)

### Authorization

[connectToken](../../README.md#connectToken), [bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getWechatIpWhitelist()`

```php
getWechatIpWhitelist(): \Zernio\Model\GetWechatIpWhitelist200Response
```

Get WeChat IP whitelist

The IPs Zernio calls WeChat from. Add all of them to the Official Account's API IP whitelist before calling POST /v1/connect/wechat/credentials.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->getWechatIpWhitelist();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getWechatIpWhitelist: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Zernio\Model\GetWechatIpWhitelist200Response**](../Model/GetWechatIpWhitelist200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getWhatsAppSdkConfig()`

```php
getWhatsAppSdkConfig($x_connect_token): \Zernio\Model\GetWhatsAppSdkConfig200Response
```

Get Embedded Signup SDK config

Returns the Meta app id and Embedded Signup configuration id the Zernio-hosted signup page uses to open Meta's popup.  Integrators do not need this endpoint: start the hosted flow with `GET /v1/connect/whatsapp?signup=hosted` and send the user to the returned `authUrl`.  Authenticates with an API key or with the connect token the hosted flow issues (`X-Connect-Token` header).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_connect_token = 'x_connect_token_example'; // string | Connect token issued by the hosted signup flow, accepted instead of an API key.

try {
    $result = $apiInstance->getWhatsAppSdkConfig($x_connect_token);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getWhatsAppSdkConfig: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_connect_token** | **string**| Connect token issued by the hosted signup flow, accepted instead of an API key. | [optional] |

### Return type

[**\Zernio\Model\GetWhatsAppSdkConfig200Response**](../Model/GetWhatsAppSdkConfig200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getWixConnectUrl()`

```php
getWixConnectUrl($profile_id, $redirect_url, $reconnect_account_id): \Zernio\Model\GetWixConnectUrl200Response
```

Get Wix site install URL

Returns the Wix installer link for the Zernio app.  ### Flow  1. The user picks one of their Wix sites there and approves the app. 2. Wix returns the browser to Zernio's internal callback, which connects that site. 3. The callback redirects to `redirect_url` (or the dashboard when omitted).  ### What the account supports  Wix is a connect-only blog platform. The connected account powers the Blogs API (`/v1/accounts/{accountId}/blogs`) and does not support social posts, inbox, analytics or ads. The site needs the Wix Blog app.  Access tokens renew by themselves. Removing the Zernio app from the site in Wix disconnects the account.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: connectToken
$config = Zernio\Configuration::getDefaultConfiguration()->setApiKey('X-Connect-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = Zernio\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Connect-Token', 'Bearer');

// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string | Your Zernio profile ID (get from /v1/profiles).
$redirect_url = 'redirect_url_example'; // string | Custom redirect after connection. Must be an absolute http(s) URL or custom app scheme such as `myapp://callback`; relative and unsafe URLs return 400.
$reconnect_account_id = 'reconnect_account_id_example'; // string | The Wix site connection being reconnected. In a workspace with no billing set up, the connect is allowed only when it returns to that same site.

try {
    $result = $apiInstance->getWixConnectUrl($profile_id, $redirect_url, $reconnect_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getWixConnectUrl: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**| Your Zernio profile ID (get from /v1/profiles). | |
| **redirect_url** | **string**| Custom redirect after connection. Must be an absolute http(s) URL or custom app scheme such as &#x60;myapp://callback&#x60;; relative and unsafe URLs return 400. | [optional] |
| **reconnect_account_id** | **string**| The Wix site connection being reconnected. In a workspace with no billing set up, the connect is allowed only when it returns to that same site. | [optional] |

### Return type

[**\Zernio\Model\GetWixConnectUrl200Response**](../Model/GetWixConnectUrl200Response.md)

### Authorization

[connectToken](../../README.md#connectToken), [bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getWordPressAuthUrl()`

```php
getWordPressAuthUrl($profile_id, $redirect_url, $reconnect_account_id): \Zernio\Model\GetWordPressAuthUrl200Response
```

Get WordPress.com OAuth connect URL

Initiates OAuth for a WordPress.com site or a Jetpack-connected site.  WordPress is a connect-only blog platform: the connected account powers the Blogs API (`/v1/accounts/{accountId}/blogs`). It does not support social posts, inbox, analytics, ads, or Shopify product operations.  ### Flow  1. Redirect the user to `authUrl`. 2. After authorization, WordPress returns the browser to Zernio's internal callback. 3. Zernio redirects to `redirect_url` (or the dashboard when omitted).  Reconnecting the same site and profile updates the stored connection in place.  ### Scopes  The consent request omits `scope` to use WordPress.com's default single-site grant. Granular scopes cannot access the `/wp/v2` article API.  Zernio checks that API before saving the connection and does not request explicit `global` authorization across all sites.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: connectToken
$config = Zernio\Configuration::getDefaultConfiguration()->setApiKey('X-Connect-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = Zernio\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Connect-Token', 'Bearer');

// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string | Your Zernio profile ID (get from /v1/profiles).
$redirect_url = 'redirect_url_example'; // string | Custom redirect after connection. Must be an absolute http(s) URL or custom app scheme such as `myapp://callback`; relative and unsafe URLs return 400.
$reconnect_account_id = 'reconnect_account_id_example'; // string | The WordPress site connection being reconnected. In a workspace with no billing set up, the connect is allowed only when it returns to that same site.

try {
    $result = $apiInstance->getWordPressAuthUrl($profile_id, $redirect_url, $reconnect_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getWordPressAuthUrl: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**| Your Zernio profile ID (get from /v1/profiles). | |
| **redirect_url** | **string**| Custom redirect after connection. Must be an absolute http(s) URL or custom app scheme such as &#x60;myapp://callback&#x60;; relative and unsafe URLs return 400. | [optional] |
| **reconnect_account_id** | **string**| The WordPress site connection being reconnected. In a workspace with no billing set up, the connect is allowed only when it returns to that same site. | [optional] |

### Return type

[**\Zernio\Model\GetWordPressAuthUrl200Response**](../Model/GetWordPressAuthUrl200Response.md)

### Authorization

[connectToken](../../README.md#connectToken), [bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getYoutubeCaptions()`

```php
getYoutubeCaptions($account_id, $video_id, $language, $format, $refresh): \Zernio\Model\GetYoutubeCaptions200Response
```

Get a YouTube video transcript

Returns the caption track YouTube already holds for one of the connected channel's own videos, as plain text plus timed cues. Use it instead of downloading and transcribing the video yourself.  Auto-generated (ASR) tracks are included: YouTube serves them to the channel owner, which is what the connected account is. Uploaded tracks win over auto-generated ones when both exist for a language.  ### Caching  We store the transcript on first read and serve it from there for 30 days, so you do not need to cache it yourself. A cached read costs no YouTube quota and does not call YouTube at all.  The first read after 30 days downloads it from YouTube again, and answers an error when YouTube refuses.  - `source` tells you which happened: `youtube` when this read downloaded it, `cache` when it came from the stored copy. - Pass `refresh=true` only when the captions actually changed on YouTube, since that re-downloads.  ### Notes  - Only videos owned by this connected channel. Anything else returns 404. - `contentDetails.caption` in YouTube's own API reads `false` on videos that DO have a serving auto-generated track, so it is not a usable availability signal. Call this endpoint and handle the 404. - YouTube generates auto-captions only for videos with recognisable speech, and can take a few hours after upload to publish them.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The connected YouTube account.
$video_id = 'video_id_example'; // string | The YouTube video id (the `platformPostId` on a synced external post).
$language = 'language_example'; // string | BCP-47 language tag as YouTube labels the track. `en` also matches an `en-GB` track. Omit to take the best available track.
$format = 'json'; // string | `json` returns timed `cues`; `srt` returns the raw SubRip body instead. `text` is present either way.
$refresh = false; // bool | Re-download from YouTube instead of serving the stored copy. Spends 200 quota units.

try {
    $result = $apiInstance->getYoutubeCaptions($account_id, $video_id, $language, $format, $refresh);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getYoutubeCaptions: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The connected YouTube account. | |
| **video_id** | **string**| The YouTube video id (the &#x60;platformPostId&#x60; on a synced external post). | |
| **language** | **string**| BCP-47 language tag as YouTube labels the track. &#x60;en&#x60; also matches an &#x60;en-GB&#x60; track. Omit to take the best available track. | [optional] |
| **format** | **string**| &#x60;json&#x60; returns timed &#x60;cues&#x60;; &#x60;srt&#x60; returns the raw SubRip body instead. &#x60;text&#x60; is present either way. | [optional] [default to &#39;json&#39;] |
| **refresh** | **bool**| Re-download from YouTube instead of serving the stored copy. Spends 200 quota units. | [optional] [default to false] |

### Return type

[**\Zernio\Model\GetYoutubeCaptions200Response**](../Model/GetYoutubeCaptions200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getYoutubePlaylists()`

```php
getYoutubePlaylists($account_id): \Zernio\Model\GetYoutubePlaylists200Response
```

List YouTube playlists

Returns the playlists available for a connected YouTube account. Use this to get a playlist ID when creating a YouTube post with the playlistId field.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $result = $apiInstance->getYoutubePlaylists($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->getYoutubePlaylists: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

### Return type

[**\Zernio\Model\GetYoutubePlaylists200Response**](../Model/GetYoutubePlaylists200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `handleOAuthCallback()`

```php
handleOAuthCallback($platform, $handle_o_auth_callback_request)
```

Complete OAuth callback

Exchange the OAuth authorization code for tokens and connect the account to the specified profile.  Facebook, Google Business Profile, Snapchat and WhatsApp are not accepted here: their account identity is a destination chosen after OAuth, which this single-shot exchange cannot do. Connect them through the redirect flow from `GET /v1/connect/{platform}`, or, for WhatsApp Embedded Signup, through `POST /v1/connect/whatsapp/embedded-signup`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$platform = 'platform_example'; // string | Social platform to complete the connect for. Discord, Slack and Telegram are absent because they are served by their own dedicated routes, documented separately.
$handle_o_auth_callback_request = new \Zernio\Model\HandleOAuthCallbackRequest(); // \Zernio\Model\HandleOAuthCallbackRequest

try {
    $apiInstance->handleOAuthCallback($platform, $handle_o_auth_callback_request);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->handleOAuthCallback: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **platform** | **string**| Social platform to complete the connect for. Discord, Slack and Telegram are absent because they are served by their own dedicated routes, documented separately. | |
| **handle_o_auth_callback_request** | [**\Zernio\Model\HandleOAuthCallbackRequest**](../Model/HandleOAuthCallbackRequest.md)|  | |

### Return type

void (empty response body)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `initiateTelegramConnect()`

```php
initiateTelegramConnect($initiate_telegram_connect_request): \Zernio\Model\InitiateTelegramConnect200Response
```

Connect Telegram directly

Connect a Telegram channel/group directly using the chat ID. Alternative to the access code flow. The bot must already be an admin in the channel/group.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$initiate_telegram_connect_request = {"chatId":"-1001234567890","profileId":"6507a1b2c3d4e5f6a7b8c9d0"}; // \Zernio\Model\InitiateTelegramConnectRequest

try {
    $result = $apiInstance->initiateTelegramConnect($initiate_telegram_connect_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->initiateTelegramConnect: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **initiate_telegram_connect_request** | [**\Zernio\Model\InitiateTelegramConnectRequest**](../Model/InitiateTelegramConnectRequest.md)|  | |

### Return type

[**\Zernio\Model\InitiateTelegramConnect200Response**](../Model/InitiateTelegramConnect200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listCampaignManagerProfiles()`

```php
listCampaignManagerProfiles($pending_data_token): \Zernio\Model\ListCampaignManagerProfiles200Response
```

List Campaign Manager 360 profiles for a pending connect

For headless flows: lists the Campaign Manager 360 user profiles (one per CM360 account) of a pending connect, so you can show your own picker.  - Listing does not consume the token. - A headless token is honored only together with your API key (or connect token) for the same profile. - It expires after one hour.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: connectToken
$config = Zernio\Configuration::getDefaultConfiguration()->setApiKey('X-Connect-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = Zernio\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Connect-Token', 'Bearer');

// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$pending_data_token = 'pending_data_token_example'; // string | Token from the headless redirect.

try {
    $result = $apiInstance->listCampaignManagerProfiles($pending_data_token);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->listCampaignManagerProfiles: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **pending_data_token** | **string**| Token from the headless redirect. | |

### Return type

[**\Zernio\Model\ListCampaignManagerProfiles200Response**](../Model/ListCampaignManagerProfiles200Response.md)

### Authorization

[connectToken](../../README.md#connectToken), [bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listConnectCustomDomains()`

```php
listConnectCustomDomains(): \Zernio\Model\ListConnectCustomDomains200Response
```

List the workspace's custom domains

The custom domains of the workspace the request acts in. A custom domain puts the hosted connect screens (the welcome screen and the result screen) on your own subdomain, such as `connect.yourbrand.com`, instead of zernio.com.  A workspace has at most one today; the list leaves room for more. Guide: [Use your own domain for connect](https://docs.zernio.com/guides/custom-domains).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->listConnectCustomDomains();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->listConnectCustomDomains: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Zernio\Model\ListConnectCustomDomains200Response**](../Model/ListConnectCustomDomains200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listFacebookPages()`

```php
listFacebookPages($profile_id, $temp_token, $x_temp_token, $connect_flow, $selection_token): \Zernio\Model\ListFacebookPages200Response
```

List Facebook pages

Lists the Facebook Pages a user can pick from after signing in, so they can choose which Page to connect.  ### Authorization by flow  - Classic connections require profileId and tempToken from the OAuth redirect. - Headless connections use X-Connect-Token. - The dashboard business-login picker instead sends only selectionToken, an encrypted grant valid for ten minutes. This requires the initiating user and current profile access, and returns only Page IDs and names.  X-Connect-Token cannot authorize business selection.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: connectToken
$config = Zernio\Configuration::getDefaultConfiguration()->setApiKey('X-Connect-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = Zernio\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Connect-Token', 'Bearer');

// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string | Profile ID from your classic connection flow. Required with tempToken.
$temp_token = 'temp_token_example'; // string | Temporary Facebook access token from the classic OAuth callback. Required with profileId unless sent in the X-Temp-Token header.
$x_temp_token = 'x_temp_token_example'; // string | The OAuth user token, in place of the tempToken query parameter. Prefer it: a query string is written to request logs along the way.
$connect_flow = 'connect_flow_example'; // string | Set by the Zernio-hosted picker, whose user token stays in an httpOnly cookie. Integrators send tempToken instead.
$selection_token = ENCRYPTED_SELECTION_TOKEN; // string | Encrypted dashboard business-login grant. Send alone instead of profileId and tempToken. Expires after ten minutes.

try {
    $result = $apiInstance->listFacebookPages($profile_id, $temp_token, $x_temp_token, $connect_flow, $selection_token);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->listFacebookPages: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**| Profile ID from your classic connection flow. Required with tempToken. | [optional] |
| **temp_token** | **string**| Temporary Facebook access token from the classic OAuth callback. Required with profileId unless sent in the X-Temp-Token header. | [optional] |
| **x_temp_token** | **string**| The OAuth user token, in place of the tempToken query parameter. Prefer it: a query string is written to request logs along the way. | [optional] |
| **connect_flow** | **string**| Set by the Zernio-hosted picker, whose user token stays in an httpOnly cookie. Integrators send tempToken instead. | [optional] |
| **selection_token** | **string**| Encrypted dashboard business-login grant. Send alone instead of profileId and tempToken. Expires after ten minutes. | [optional] |

### Return type

[**\Zernio\Model\ListFacebookPages200Response**](../Model/ListFacebookPages200Response.md)

### Authorization

[connectToken](../../README.md#connectToken), [bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listGoogleAnalyticsProperties()`

```php
listGoogleAnalyticsProperties($pending_data_token): \Zernio\Model\ListGoogleAnalyticsProperties200Response
```

List Google Analytics properties for a pending connect

For headless flows: lists the GA4 properties of a pending Google Analytics connect, so you can show your own picker.  ### Flow  1. The connect started with `redirect_url=...?headless=true`, and the Google account can read several GA4 properties. 2. Zernio redirects to your `redirect_url` with `step=select_property`, `profileId`, `platform=googleanalytics` and a `pendingDataToken`. 3. Call this to list the properties and show your own picker. 4. Call `POST /v1/connect/googleanalytics/select-property`.  ### Token  - Listing does not consume the token. - A headless token passes through your own URLs, so it is honored only together with your API key (or connect token) for the same profile. - It expires after one hour.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: connectToken
$config = Zernio\Configuration::getDefaultConfiguration()->setApiKey('X-Connect-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = Zernio\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Connect-Token', 'Bearer');

// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$pending_data_token = 'pending_data_token_example'; // string | Token from the headless redirect.

try {
    $result = $apiInstance->listGoogleAnalyticsProperties($pending_data_token);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->listGoogleAnalyticsProperties: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **pending_data_token** | **string**| Token from the headless redirect. | |

### Return type

[**\Zernio\Model\ListGoogleAnalyticsProperties200Response**](../Model/ListGoogleAnalyticsProperties200Response.md)

### Authorization

[connectToken](../../README.md#connectToken), [bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listGoogleBusinessCategories()`

```php
listGoogleBusinessCategories($account_id, $region_code, $language_code, $query, $page_token): \Zernio\Model\ListGoogleBusinessCategories200Response
```

List Google Business Profile categories

Lists the business categories Google accepts for a region, localized to `languageCode`. Use the returned `name` (e.g. `categories/gcid:afghani_restaurant`) as the primary category when creating or updating a location.  Not location-scoped: works for a Google Business Profile account that has no location yet.  `query` matches only the START of the display name in `languageCode` (`Restaurante` returns `Restaurante afgano`, but `afgano` returns nothing). Results are paginated with `nextPageToken`, 100 per page.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The Zernio account ID (from /v1/accounts)
$region_code = ES; // string | CLDR region code the categories are relevant for (e.g. \"US\", \"ES\").
$language_code = es; // string | BCP-47 language code the category names are returned in (e.g. \"en\", \"es\").
$query = 'query_example'; // string | Prefix of the localized category display name.
$page_token = 'page_token_example'; // string | Pagination token from a previous response's nextPageToken field.

try {
    $result = $apiInstance->listGoogleBusinessCategories($account_id, $region_code, $language_code, $query, $page_token);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->listGoogleBusinessCategories: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The Zernio account ID (from /v1/accounts) | |
| **region_code** | **string**| CLDR region code the categories are relevant for (e.g. \&quot;US\&quot;, \&quot;ES\&quot;). | |
| **language_code** | **string**| BCP-47 language code the category names are returned in (e.g. \&quot;en\&quot;, \&quot;es\&quot;). | |
| **query** | **string**| Prefix of the localized category display name. | [optional] |
| **page_token** | **string**| Pagination token from a previous response&#39;s nextPageToken field. | [optional] |

### Return type

[**\Zernio\Model\ListGoogleBusinessCategories200Response**](../Model/ListGoogleBusinessCategories200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listGoogleBusinessLocations()`

```php
listGoogleBusinessLocations($profile_id, $pending_data_token, $temp_token, $search, $filter): \Zernio\Model\ListGoogleBusinessLocations200Response
```

List Google Business Profile locations

For headless flows. Returns the list of Google Business Profile locations the user can manage. Use pendingDataToken (from the OAuth callback redirect) to list locations without consuming the token, so it remains available for select-location. Use X-Connect-Token header if connecting via API key.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: connectToken
$config = Zernio\Configuration::getDefaultConfiguration()->setApiKey('X-Connect-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = Zernio\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Connect-Token', 'Bearer');

// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string | Profile ID from your connection flow. Required for auth validation when provided.
$pending_data_token = 'pending_data_token_example'; // string | Token from the OAuth callback redirect. Preferred over tempToken because it preserves server-side token storage. One of pendingDataToken or tempToken is required.
$temp_token = 'temp_token_example'; // string | Legacy. Direct Google access token. Use pendingDataToken instead when available.
$search = 'search_example'; // string | Free-text search on the business name, applied server-side by Google. Use this for accounts that own many locations (the response is bounded, see hasMore) so the user can find a specific location without loading the full list.
$filter = 'filter_example'; // string | Raw Google Business Information API filter expression (advanced; takes precedence over search). Supports fields such as title, storeCode, storefront_address.postal_code, labels and categories, e.g. storeCode=\"LH279411\". See Google's \"Work with location data\" guide.

try {
    $result = $apiInstance->listGoogleBusinessLocations($profile_id, $pending_data_token, $temp_token, $search, $filter);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->listGoogleBusinessLocations: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**| Profile ID from your connection flow. Required for auth validation when provided. | [optional] |
| **pending_data_token** | **string**| Token from the OAuth callback redirect. Preferred over tempToken because it preserves server-side token storage. One of pendingDataToken or tempToken is required. | [optional] |
| **temp_token** | **string**| Legacy. Direct Google access token. Use pendingDataToken instead when available. | [optional] |
| **search** | **string**| Free-text search on the business name, applied server-side by Google. Use this for accounts that own many locations (the response is bounded, see hasMore) so the user can find a specific location without loading the full list. | [optional] |
| **filter** | **string**| Raw Google Business Information API filter expression (advanced; takes precedence over search). Supports fields such as title, storeCode, storefront_address.postal_code, labels and categories, e.g. storeCode&#x3D;\&quot;LH279411\&quot;. See Google&#39;s \&quot;Work with location data\&quot; guide. | [optional] |

### Return type

[**\Zernio\Model\ListGoogleBusinessLocations200Response**](../Model/ListGoogleBusinessLocations200Response.md)

### Authorization

[connectToken](../../README.md#connectToken), [bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listGoogleSearchConsoleSites()`

```php
listGoogleSearchConsoleSites($pending_data_token): \Zernio\Model\ListGoogleSearchConsoleSites200Response
```

List Search Console sites for a pending connect

For headless flows: lists the verified Search Console sites of a pending connect, so you can show your own picker.  ### Flow  1. The connect started with `redirect_url=...?headless=true`, and the Google account has several verified sites. 2. Zernio redirects to your `redirect_url` with `step=select_site`, `profileId`, `platform=googlesearchconsole` and a `pendingDataToken`. 3. Call this to list the sites and show your own picker. 4. Call `POST /v1/connect/googlesearchconsole/select-site`.  ### Token  - Listing does not consume the token. - A headless token passes through your own URLs, so it is honored only together with your API key (or connect token) for the same profile. - It expires after one hour.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: connectToken
$config = Zernio\Configuration::getDefaultConfiguration()->setApiKey('X-Connect-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = Zernio\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Connect-Token', 'Bearer');

// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$pending_data_token = 'pending_data_token_example'; // string | Token from the headless redirect.

try {
    $result = $apiInstance->listGoogleSearchConsoleSites($pending_data_token);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->listGoogleSearchConsoleSites: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **pending_data_token** | **string**| Token from the headless redirect. | |

### Return type

[**\Zernio\Model\ListGoogleSearchConsoleSites200Response**](../Model/ListGoogleSearchConsoleSites200Response.md)

### Authorization

[connectToken](../../README.md#connectToken), [bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listInstagramPages()`

```php
listInstagramPages($profile_id, $temp_token, $x_temp_token, $connect_flow): \Zernio\Model\ListInstagramPages200Response
```

List Pages with a linked Instagram account

Completes the `loginMethod=facebook_login` Instagram flow, i.e. \"Instagram API with Facebook Login\".  ### Flow  1. The user authorizes on Facebook. 2. Extract `tempToken` from the redirect params (headless mode adds `step=select_account`). 3. Pass it here to list the Facebook Pages they manage.  Only Pages that have a linked Instagram professional account are returned, so an empty array means the user has no eligible Page. Use the X-Connect-Token header if connecting via API key.  Not used by the default `instagram_login` flow, which creates the account without a selection step.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: connectToken
$config = Zernio\Configuration::getDefaultConfiguration()->setApiKey('X-Connect-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = Zernio\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Connect-Token', 'Bearer');

// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string | Profile ID from your connection flow
$temp_token = 'temp_token_example'; // string | Long-lived Facebook user access token from the OAuth callback redirect. Required unless sent in the X-Temp-Token header.
$x_temp_token = 'x_temp_token_example'; // string | The OAuth user token, in place of the tempToken query parameter. Prefer it: a query string is written to request logs along the way.
$connect_flow = 'connect_flow_example'; // string | Set by the Zernio-hosted picker, whose user token stays in an httpOnly cookie. Integrators send tempToken instead.

try {
    $result = $apiInstance->listInstagramPages($profile_id, $temp_token, $x_temp_token, $connect_flow);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->listInstagramPages: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**| Profile ID from your connection flow | |
| **temp_token** | **string**| Long-lived Facebook user access token from the OAuth callback redirect. Required unless sent in the X-Temp-Token header. | [optional] |
| **x_temp_token** | **string**| The OAuth user token, in place of the tempToken query parameter. Prefer it: a query string is written to request logs along the way. | [optional] |
| **connect_flow** | **string**| Set by the Zernio-hosted picker, whose user token stays in an httpOnly cookie. Integrators send tempToken instead. | [optional] |

### Return type

[**\Zernio\Model\ListInstagramPages200Response**](../Model/ListInstagramPages200Response.md)

### Authorization

[connectToken](../../README.md#connectToken), [bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listLinkedInOrganizations()`

```php
listLinkedInOrganizations($org_ids, $temp_token, $x_temp_token): \Zernio\Model\ListLinkedInOrganizations200Response
```

List LinkedIn orgs

Fetch full LinkedIn organization details (logos, vanity names, websites) for custom UI. No authentication required, only the tempToken from OAuth.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$org_ids = 12345678,87654321,11111111; // string | Comma-separated list of organization IDs to fetch details for (max 100)
$temp_token = 'temp_token_example'; // string | The temporary LinkedIn access token from the OAuth redirect. Required unless sent in the X-Temp-Token header.
$x_temp_token = 'x_temp_token_example'; // string | The OAuth user token, in place of the tempToken query parameter. Prefer it: a query string is written to request logs along the way.

try {
    $result = $apiInstance->listLinkedInOrganizations($org_ids, $temp_token, $x_temp_token);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->listLinkedInOrganizations: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **org_ids** | **string**| Comma-separated list of organization IDs to fetch details for (max 100) | |
| **temp_token** | **string**| The temporary LinkedIn access token from the OAuth redirect. Required unless sent in the X-Temp-Token header. | [optional] |
| **x_temp_token** | **string**| The OAuth user token, in place of the tempToken query parameter. Prefer it: a query string is written to request logs along the way. | [optional] |

### Return type

[**\Zernio\Model\ListLinkedInOrganizations200Response**](../Model/ListLinkedInOrganizations200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listOAuthApps()`

```php
listOAuthApps($limit, $cursor): \Zernio\Model\ListOAuthApps200Response
```

List your OAuth apps

Lists your own OAuth apps on social platforms. Add as many as you need, any number per platform.  A connect runs on one when it passes its id as `oauthAppId`. The consent screen then shows your app's name and logo, and the platform's rate limits and quotas are your app's.  Also lists, in `platforms`, which platforms accept your own app and what to set up on each.  Pages are ordered by id: pass `pagination.nextCursor` back as `cursor` until it is null.  Like every OAuth-app call, it needs the account owner or a full-access team member, on a session or a full-scope API key.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$limit = 50; // int
$cursor = 'cursor_example'; // string | `pagination.nextCursor` from the previous page.

try {
    $result = $apiInstance->listOAuthApps($limit, $cursor);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->listOAuthApps: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **limit** | **int**|  | [optional] [default to 50] |
| **cursor** | **string**| &#x60;pagination.nextCursor&#x60; from the previous page. | [optional] |

### Return type

[**\Zernio\Model\ListOAuthApps200Response**](../Model/ListOAuthApps200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listOrgConnectionUsers()`

```php
listOrgConnectionUsers($org_connection_id, $cursor): \Zernio\Model\ListOrgConnectionUsers200Response
```

List an organization's users

The organization's users, 100 per page, with whether each is allowed and the `accountId` of those already added.  Google needs `adminEmail` on the connection and the directory scope delegated.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$org_connection_id = 'org_connection_id_example'; // string
$cursor = 'cursor_example'; // string

try {
    $result = $apiInstance->listOrgConnectionUsers($org_connection_id, $cursor);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->listOrgConnectionUsers: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **org_connection_id** | **string**|  | |
| **cursor** | **string**|  | [optional] |

### Return type

[**\Zernio\Model\ListOrgConnectionUsers200Response**](../Model/ListOrgConnectionUsers200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listOrgConnections()`

```php
listOrgConnections($profile_id): \Zernio\Model\ListOrgConnections200Response
```

List organization connections

The Google Workspace and Microsoft 365 organization connections, newest first. Pass `profileId` to list one profile; omit it to list every profile the API key can access (a profile-restricted key or team member only sees its own profiles).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string | Limit the list to one profile. Omit to list across every accessible profile.

try {
    $result = $apiInstance->listOrgConnections($profile_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->listOrgConnections: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**| Limit the list to one profile. Omit to list across every accessible profile. | [optional] |

### Return type

[**\Zernio\Model\ListOrgConnections200Response**](../Model/ListOrgConnections200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listPinterestBoardsForSelection()`

```php
listPinterestBoardsForSelection($x_connect_token, $profile_id, $temp_token): \Zernio\Model\ListPinterestBoardsForSelection200Response
```

List Pinterest boards

For headless flows. Returns Pinterest boards the user can post to. Use X-Connect-Token from the redirect URL.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_connect_token = 'x_connect_token_example'; // string | Short-lived connect token from the OAuth redirect
$profile_id = 'profile_id_example'; // string | Your Zernio profile ID
$temp_token = 'temp_token_example'; // string | Temporary Pinterest access token from the OAuth callback redirect

try {
    $result = $apiInstance->listPinterestBoardsForSelection($x_connect_token, $profile_id, $temp_token);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->listPinterestBoardsForSelection: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_connect_token** | **string**| Short-lived connect token from the OAuth redirect | |
| **profile_id** | **string**| Your Zernio profile ID | |
| **temp_token** | **string**| Temporary Pinterest access token from the OAuth callback redirect | |

### Return type

[**\Zernio\Model\ListPinterestBoardsForSelection200Response**](../Model/ListPinterestBoardsForSelection200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listSlackChannels()`

```php
listSlackChannels($profile_id, $pending_data_token, $account_id, $redirect_url, $scopes, $purpose): \Zernio\Model\ListSlackChannels200Response
```

List Slack channels for the channel picker

Serves the channel picker of the Slack connect flow. Slack's OAuth installs the bot into a workspace, not a channel, so after the redirect the caller lists the workspace's channels here and finalizes one with `POST /v1/connect/slack`.  Served by a dedicated route that shadows `GET /v1/connect/{platform}` for `slack`.  ### Parameters  Send exactly one of:  - `pendingDataToken`: first connect. The nonce from the OAuth redirect, bound to the same `profileId`. - `accountId`: add another channel to a workspace already connected. The existing Slack account's workspace token is reused, no re-OAuth.  With neither, the endpoint behaves like `GET /v1/connect/{platform}` and returns `authUrl` and `state` to start the OAuth flow.  ### Channels  Channels are read live from Slack (`conversations.list`, public and private, archived excluded, up to 2,000).  `isMember` says whether the Zernio bot is already in the channel. A public channel is joined automatically on finalize; a private one must be invited (`/invite @Zernio`) first.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string | Zernio profile the channel account will belong to. Must match the profile the OAuth flow was started on when `pendingDataToken` is used.
$pending_data_token = 'pending_data_token_example'; // string | Nonce from the OAuth redirect (first connect).
$account_id = 'account_id_example'; // string | Existing active Slack account (yours or a team member's) whose workspace token is reused.
$redirect_url = 'redirect_url_example'; // string | Start-OAuth mode only: where to send the user after the connect completes. `redirectUrl` is accepted as an alias.
$scopes = posting; // string | Start-OAuth mode only. Comma-separated permission areas to request instead of the full Slack scope set, same semantics as `scopes` on `GET /v1/connect/{platform}`. Omit it to request everything.  - `posting`: installs the bot with the channel scopes it needs to post. - `messaging`: adds the history, DM and reaction scopes the inbox reads. - `analytics`, `comments`, `ads`: add nothing on Slack.
$purpose = 'purpose_example'; // string | Start-OAuth mode only. Connect the account for notifications only. Slack and Telegram only: `GET /v1/connect/{platform}` returns 400 for any other platform, and other platforms' own connect endpoints ignore it.  The account is free, receives Zernio notifications, and cannot publish. To publish with it, connect it again without `purpose`. Refused with 400 when the channel or chat is already connected for publishing: connect a separate one for notifications.  Adding another channel with `accountId` keeps the notifications-only setting of the account whose workspace token it reuses.

try {
    $result = $apiInstance->listSlackChannels($profile_id, $pending_data_token, $account_id, $redirect_url, $scopes, $purpose);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->listSlackChannels: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**| Zernio profile the channel account will belong to. Must match the profile the OAuth flow was started on when &#x60;pendingDataToken&#x60; is used. | |
| **pending_data_token** | **string**| Nonce from the OAuth redirect (first connect). | [optional] |
| **account_id** | **string**| Existing active Slack account (yours or a team member&#39;s) whose workspace token is reused. | [optional] |
| **redirect_url** | **string**| Start-OAuth mode only: where to send the user after the connect completes. &#x60;redirectUrl&#x60; is accepted as an alias. | [optional] |
| **scopes** | **string**| Start-OAuth mode only. Comma-separated permission areas to request instead of the full Slack scope set, same semantics as &#x60;scopes&#x60; on &#x60;GET /v1/connect/{platform}&#x60;. Omit it to request everything.  - &#x60;posting&#x60;: installs the bot with the channel scopes it needs to post. - &#x60;messaging&#x60;: adds the history, DM and reaction scopes the inbox reads. - &#x60;analytics&#x60;, &#x60;comments&#x60;, &#x60;ads&#x60;: add nothing on Slack. | [optional] |
| **purpose** | **string**| Start-OAuth mode only. Connect the account for notifications only. Slack and Telegram only: &#x60;GET /v1/connect/{platform}&#x60; returns 400 for any other platform, and other platforms&#39; own connect endpoints ignore it.  The account is free, receives Zernio notifications, and cannot publish. To publish with it, connect it again without &#x60;purpose&#x60;. Refused with 400 when the channel or chat is already connected for publishing: connect a separate one for notifications.  Adding another channel with &#x60;accountId&#x60; keeps the notifications-only setting of the account whose workspace token it reuses. | [optional] |

### Return type

[**\Zernio\Model\ListSlackChannels200Response**](../Model/ListSlackChannels200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listSnapchatProfiles()`

```php
listSnapchatProfiles($x_connect_token, $profile_id, $temp_token): \Zernio\Model\ListSnapchatProfiles200Response
```

List Snapchat profiles

For headless flows. Returns Snapchat Public Profiles the user can post to. Use X-Connect-Token from the redirect URL.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_connect_token = 'x_connect_token_example'; // string | Short-lived connect token from the OAuth redirect
$profile_id = 'profile_id_example'; // string | Your Zernio profile ID
$temp_token = 'temp_token_example'; // string | Temporary Snapchat access token from the OAuth callback redirect

try {
    $result = $apiInstance->listSnapchatProfiles($x_connect_token, $profile_id, $temp_token);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->listSnapchatProfiles: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_connect_token** | **string**| Short-lived connect token from the OAuth redirect | |
| **profile_id** | **string**| Your Zernio profile ID | |
| **temp_token** | **string**| Temporary Snapchat access token from the OAuth callback redirect | |

### Return type

[**\Zernio\Model\ListSnapchatProfiles200Response**](../Model/ListSnapchatProfiles200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listWhatsAppPhoneNumbers()`

```php
listWhatsAppPhoneNumbers($profile_id, $temp_token, $x_temp_token, $connect_flow, $x_connect_token): \Zernio\Model\ListWhatsAppPhoneNumbers200Response
```

List numbers for selection

Fetch the WhatsApp phone numbers available across the user's WhatsApp Business Accounts (WABAs) after a headless OAuth flow.  WhatsApp OAuth grants access at the WABA level. When a connected WABA has 2 or more phone numbers, you must call this endpoint to list them and then `POST /v1/connect/whatsapp/select-phone-number` to bind one to the Zernio profile. Single-phone WABAs auto-complete during the OAuth callback and never reach this endpoint.  Use the `profileId` and `tempToken` returned in the headless redirect (`step=select_phone_number`).  Alternative: if you already know `wabaId` and `phoneNumberId` (e.g. from Meta Business Suite), use `connectWhatsAppCredentials` instead, which skips this two-step flow.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string | The Zernio profile ID from the headless redirect
$temp_token = 'temp_token_example'; // string | The temporary access token from the headless redirect. Required unless sent in the X-Temp-Token header.
$x_temp_token = 'x_temp_token_example'; // string | The OAuth user token, in place of the tempToken query parameter. Prefer it: a query string is written to request logs along the way.
$connect_flow = 'connect_flow_example'; // string | Set by the Zernio-hosted picker, whose user token stays in an httpOnly cookie. Integrators send tempToken instead.
$x_connect_token = 'x_connect_token_example'; // string | Alternative auth for API users' end customers (used when the bearer token is scoped to a different user)

try {
    $result = $apiInstance->listWhatsAppPhoneNumbers($profile_id, $temp_token, $x_temp_token, $connect_flow, $x_connect_token);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->listWhatsAppPhoneNumbers: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**| The Zernio profile ID from the headless redirect | |
| **temp_token** | **string**| The temporary access token from the headless redirect. Required unless sent in the X-Temp-Token header. | [optional] |
| **x_temp_token** | **string**| The OAuth user token, in place of the tempToken query parameter. Prefer it: a query string is written to request logs along the way. | [optional] |
| **connect_flow** | **string**| Set by the Zernio-hosted picker, whose user token stays in an httpOnly cookie. Integrators send tempToken instead. | [optional] |
| **x_connect_token** | **string**| Alternative auth for API users&#39; end customers (used when the bearer token is scoped to a different user) | [optional] |

### Return type

[**\Zernio\Model\ListWhatsAppPhoneNumbers200Response**](../Model/ListWhatsAppPhoneNumbers200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `resyncPageWebhookSubscription()`

```php
resyncPageWebhookSubscription($account_id): \Zernio\Model\ResyncPageWebhookSubscription200Response
```

Re-subscribe an account to Zernio's webhooks

Re-sends the full field set to Meta and returns the subscription read back afterwards. Meta only honours the field set sent at subscribe time, so a Page connected before a field existed stays without it until this runs. The response reflects what Meta actually granted, not what was requested.  For an Instagram account connected through Instagram Login, Meta can keep listing a subscription while delivering nothing, and re-sending the fields over it changes nothing. So this call deletes the subscription and creates it again, and `recreated` is true when the record id moved.  Events can be missed during the short window in between, so use it when delivery has stopped, not periodically. An Instagram account connected through Facebook Login returns 409.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $result = $apiInstance->resyncPageWebhookSubscription($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->resyncPageWebhookSubscription: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

### Return type

[**\Zernio\Model\ResyncPageWebhookSubscription200Response**](../Model/ResyncPageWebhookSubscription200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `searchGoogleBusinessLocations()`

```php
searchGoogleBusinessLocations($account_id, $search_google_business_locations_request): \Zernio\Model\SearchGoogleBusinessLocations200Response
```

Search existing Google listings

Searches Google Maps for listings that match a business name or a partial location, so you can check whether the business already exists before creating a new listing.  Not location-scoped: works for a Google Business Profile account that has no location yet.  Send exactly one of `query` (free text) or `location` (a partial location with at least `title`). Google returns at most 10 matches and does not paginate.  `requestAdminRightsUri` is present only when the listing is already claimed; send the business owner there to request admin rights instead of creating a duplicate.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The Zernio account ID (from /v1/accounts)
$search_google_business_locations_request = {"query":"Cafe Central Madrid"}; // \Zernio\Model\SearchGoogleBusinessLocationsRequest

try {
    $result = $apiInstance->searchGoogleBusinessLocations($account_id, $search_google_business_locations_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->searchGoogleBusinessLocations: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The Zernio account ID (from /v1/accounts) | |
| **search_google_business_locations_request** | [**\Zernio\Model\SearchGoogleBusinessLocationsRequest**](../Model/SearchGoogleBusinessLocationsRequest.md)|  | |

### Return type

[**\Zernio\Model\SearchGoogleBusinessLocations200Response**](../Model/SearchGoogleBusinessLocations200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `selectCampaignManagerProfile()`

```php
selectCampaignManagerProfile($select_campaign_manager_profile_request): \Zernio\Model\SelectCampaignManagerProfile200Response
```

Connect the chosen Campaign Manager 360 profile

For headless flows. Connects the CM360 user profile the user picked as a `campaignmanager360` account and returns where to send the user next.  Consumes the `pendingDataToken`; a refused or failed attempt leaves it usable for a retry. Send your API key (or connect token) for the same profile with a headless token.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: connectToken
$config = Zernio\Configuration::getDefaultConfiguration()->setApiKey('X-Connect-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = Zernio\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Connect-Token', 'Bearer');

// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$select_campaign_manager_profile_request = new \Zernio\Model\SelectCampaignManagerProfileRequest(); // \Zernio\Model\SelectCampaignManagerProfileRequest

try {
    $result = $apiInstance->selectCampaignManagerProfile($select_campaign_manager_profile_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->selectCampaignManagerProfile: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **select_campaign_manager_profile_request** | [**\Zernio\Model\SelectCampaignManagerProfileRequest**](../Model/SelectCampaignManagerProfileRequest.md)|  | |

### Return type

[**\Zernio\Model\SelectCampaignManagerProfile200Response**](../Model/SelectCampaignManagerProfile200Response.md)

### Authorization

[connectToken](../../README.md#connectToken), [bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `selectFacebookPage()`

```php
selectFacebookPage($select_facebook_page_request): \Zernio\Model\SelectFacebookPage200Response
```

Select Facebook page

Connects the Facebook Page the user picked after signing in, completing the Facebook or Meta Ads connection.  ### Two ways to call it  - Classic Facebook Page connection: send profileId, pageId, tempToken and userProfile. Use X-Connect-Token for headless connections. - Dashboard business-login picker: send only selectionToken and pageId to complete a Meta Ads connection.  ### Business selection  The server verifies the initiating user, profile access, current grants and connection eligibility. The profile, platform token, ad-account scope and return URL come only from the encrypted grant.  Business selection requires a session or bearer authentication for the initiating user; X-Connect-Token is not accepted.  It returns redirect_url with connected=metaads on success or an eligibility error redirect.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: connectToken
$config = Zernio\Configuration::getDefaultConfiguration()->setApiKey('X-Connect-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = Zernio\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Connect-Token', 'Bearer');

// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$select_facebook_page_request = {"profileId":"507f1f77bcf86cd799439011","pageId":"123456789","tempToken":"EAAxxxxx...","userProfile":{"id":"987654321","username":"john.doe","displayName":"John Doe","profilePicture":"https://...","profileUrl":"https://facebook.com/987654321","bio":null},"redirect_url":"https://yourdomain.com/integrations/callback"}; // \Zernio\Model\SelectFacebookPageRequest

try {
    $result = $apiInstance->selectFacebookPage($select_facebook_page_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->selectFacebookPage: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **select_facebook_page_request** | [**\Zernio\Model\SelectFacebookPageRequest**](../Model/SelectFacebookPageRequest.md)|  | |

### Return type

[**\Zernio\Model\SelectFacebookPage200Response**](../Model/SelectFacebookPage200Response.md)

### Authorization

[connectToken](../../README.md#connectToken), [bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `selectGoogleAnalyticsProperty()`

```php
selectGoogleAnalyticsProperty($select_google_analytics_property_request): \Zernio\Model\SelectGoogleAnalyticsProperty200Response
```

Connect the chosen Google Analytics property

For headless flows. Connects the property the user picked as a `googleanalytics` account and returns where to send the user next.  - On success: your `redirect_url` with `connected=googleanalytics`, `profileId`, `accountId` and `username`. - When the connect was refused (for example a billing block): an `error`.  Consumes the `pendingDataToken`; a refused or failed attempt leaves it usable for a retry.  Send your API key (or connect token) for the same profile with a headless token.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: connectToken
$config = Zernio\Configuration::getDefaultConfiguration()->setApiKey('X-Connect-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = Zernio\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Connect-Token', 'Bearer');

// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$select_google_analytics_property_request = new \Zernio\Model\SelectGoogleAnalyticsPropertyRequest(); // \Zernio\Model\SelectGoogleAnalyticsPropertyRequest

try {
    $result = $apiInstance->selectGoogleAnalyticsProperty($select_google_analytics_property_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->selectGoogleAnalyticsProperty: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **select_google_analytics_property_request** | [**\Zernio\Model\SelectGoogleAnalyticsPropertyRequest**](../Model/SelectGoogleAnalyticsPropertyRequest.md)|  | |

### Return type

[**\Zernio\Model\SelectGoogleAnalyticsProperty200Response**](../Model/SelectGoogleAnalyticsProperty200Response.md)

### Authorization

[connectToken](../../README.md#connectToken), [bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `selectGoogleBusinessLocation()`

```php
selectGoogleBusinessLocation($select_google_business_location_request): \Zernio\Model\SelectGoogleBusinessLocation200Response
```

Select Google Business Profile location

Complete the headless Google Business Profile flow by saving the user's selected location. The pendingDataToken is returned in your redirect URL after OAuth completes (step=select_location). Tokens and profile data are stored server-side, so only the pendingDataToken is needed here. Use X-Connect-Token header if connecting via API key.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: connectToken
$config = Zernio\Configuration::getDefaultConfiguration()->setApiKey('X-Connect-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = Zernio\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Connect-Token', 'Bearer');

// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$select_google_business_location_request = {"profileId":"507f1f77bcf86cd799439011","locationId":"9281089117903930794","accountId":"accounts/113303573364907650416","pendingDataToken":"a1b2c3d4e5f6...","redirect_url":"https://yourdomain.com/integrations/callback"}; // \Zernio\Model\SelectGoogleBusinessLocationRequest

try {
    $result = $apiInstance->selectGoogleBusinessLocation($select_google_business_location_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->selectGoogleBusinessLocation: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **select_google_business_location_request** | [**\Zernio\Model\SelectGoogleBusinessLocationRequest**](../Model/SelectGoogleBusinessLocationRequest.md)|  | |

### Return type

[**\Zernio\Model\SelectGoogleBusinessLocation200Response**](../Model/SelectGoogleBusinessLocation200Response.md)

### Authorization

[connectToken](../../README.md#connectToken), [bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `selectGoogleSearchConsoleSite()`

```php
selectGoogleSearchConsoleSite($select_google_search_console_site_request): \Zernio\Model\SelectGoogleSearchConsoleSite200Response
```

Connect the chosen Search Console site

For headless flows. Connects the site the user picked as a `googlesearchconsole` account and returns where to send the user next.  - On success: your `redirect_url` with `connected=googlesearchconsole`, `profileId`, `accountId` and `username`. - When the connect was refused (for example a billing block): an `error`.  Consumes the `pendingDataToken`; a refused or failed attempt leaves it usable for a retry.  Send your API key (or connect token) for the same profile with a headless token.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: connectToken
$config = Zernio\Configuration::getDefaultConfiguration()->setApiKey('X-Connect-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = Zernio\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Connect-Token', 'Bearer');

// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$select_google_search_console_site_request = new \Zernio\Model\SelectGoogleSearchConsoleSiteRequest(); // \Zernio\Model\SelectGoogleSearchConsoleSiteRequest

try {
    $result = $apiInstance->selectGoogleSearchConsoleSite($select_google_search_console_site_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->selectGoogleSearchConsoleSite: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **select_google_search_console_site_request** | [**\Zernio\Model\SelectGoogleSearchConsoleSiteRequest**](../Model/SelectGoogleSearchConsoleSiteRequest.md)|  | |

### Return type

[**\Zernio\Model\SelectGoogleSearchConsoleSite200Response**](../Model/SelectGoogleSearchConsoleSite200Response.md)

### Authorization

[connectToken](../../README.md#connectToken), [bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `selectInstagramAccount()`

```php
selectInstagramAccount($select_instagram_account_request): \Zernio\Model\SelectInstagramAccount200Response
```

Select the Page whose Instagram account to connect

Saves the selected Page as an Instagram account connected via Facebook Login. The Page access token becomes the account's access token, so every Instagram call for it runs against the Facebook Graph host.  A different Instagram account is added next to any already connected on the profile; picking one already connected refreshes it.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: connectToken
$config = Zernio\Configuration::getDefaultConfiguration()->setApiKey('X-Connect-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = Zernio\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Connect-Token', 'Bearer');

// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$select_instagram_account_request = {"profileId":"507f1f77bcf86cd799439011","pageId":"811889972008357","tempToken":"EAAxxxxx...","redirect_url":"https://yourdomain.com/integrations/callback"}; // \Zernio\Model\SelectInstagramAccountRequest

try {
    $result = $apiInstance->selectInstagramAccount($select_instagram_account_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->selectInstagramAccount: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **select_instagram_account_request** | [**\Zernio\Model\SelectInstagramAccountRequest**](../Model/SelectInstagramAccountRequest.md)|  | |

### Return type

[**\Zernio\Model\SelectInstagramAccount200Response**](../Model/SelectInstagramAccount200Response.md)

### Authorization

[connectToken](../../README.md#connectToken), [bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `selectLinkedInOrganization()`

```php
selectLinkedInOrganization($select_linked_in_organization_request): \Zernio\Model\SelectLinkedInOrganization200Response
```

Select LinkedIn org

Complete the LinkedIn connection flow. Set accountType to \"personal\" or \"organization\" to connect as a company page. Use X-Connect-Token if connecting via API key.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$select_linked_in_organization_request = {"profileId":"64f0a1b2c3d4e5f6a7b8c9d0","tempToken":"AQX...","userProfile":{"id":"abc123","username":"johndoe","displayName":"John Doe","profilePicture":"https://media.licdn.com/dms/image/v2/..."},"accountType":"personal"}; // \Zernio\Model\SelectLinkedInOrganizationRequest

try {
    $result = $apiInstance->selectLinkedInOrganization($select_linked_in_organization_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->selectLinkedInOrganization: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **select_linked_in_organization_request** | [**\Zernio\Model\SelectLinkedInOrganizationRequest**](../Model/SelectLinkedInOrganizationRequest.md)|  | |

### Return type

[**\Zernio\Model\SelectLinkedInOrganization200Response**](../Model/SelectLinkedInOrganization200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `selectPinterestBoard()`

```php
selectPinterestBoard($select_pinterest_board_request): \Zernio\Model\SelectPinterestBoard200Response
```

Select Pinterest board

Complete the Pinterest connection flow. After OAuth, use this endpoint to save the selected board and complete the account connection. Use the X-Connect-Token header if you initiated the connection via API key.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$select_pinterest_board_request = {"profileId":"64f0a1b2c3d4e5f6a7b8c9d0","boardId":"123456789012345678","boardName":"Marketing Ideas","tempToken":"pina_...","userProfile":{"id":"user123","username":"mybrand","displayName":"My Brand","profilePicture":"https://i.pinimg.com/..."},"redirect_url":"https://yourapp.com/callback"}; // \Zernio\Model\SelectPinterestBoardRequest

try {
    $result = $apiInstance->selectPinterestBoard($select_pinterest_board_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->selectPinterestBoard: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **select_pinterest_board_request** | [**\Zernio\Model\SelectPinterestBoardRequest**](../Model/SelectPinterestBoardRequest.md)|  | |

### Return type

[**\Zernio\Model\SelectPinterestBoard200Response**](../Model/SelectPinterestBoard200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `selectSnapchatProfile()`

```php
selectSnapchatProfile($select_snapchat_profile_request, $x_connect_token): \Zernio\Model\SelectSnapchatProfile200Response
```

Select Snapchat profile

Complete the Snapchat connection flow by saving the selected Public Profile. Snapchat requires a Public Profile to publish content. Use X-Connect-Token if connecting via API key.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$select_snapchat_profile_request = {"profileId":"64f0a1b2c3d4e5f6a7b8c9d0","selectedPublicProfile":{"id":"abc123-def456","display_name":"My Brand","username":"mybrand","profile_image_url":"https://cf-st.sc-cdn.net/...","subscriber_count":15000},"tempToken":"eyJ...","userProfile":{"id":"user123","username":"mybrand","displayName":"My Brand","profilePicture":"https://cf-st.sc-cdn.net/..."},"redirect_url":"https://yourapp.com/callback"}; // \Zernio\Model\SelectSnapchatProfileRequest
$x_connect_token = 'x_connect_token_example'; // string | Short-lived connect token from the OAuth redirect (for API users)

try {
    $result = $apiInstance->selectSnapchatProfile($select_snapchat_profile_request, $x_connect_token);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->selectSnapchatProfile: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **select_snapchat_profile_request** | [**\Zernio\Model\SelectSnapchatProfileRequest**](../Model/SelectSnapchatProfileRequest.md)|  | |
| **x_connect_token** | **string**| Short-lived connect token from the OAuth redirect (for API users) | [optional] |

### Return type

[**\Zernio\Model\SelectSnapchatProfile200Response**](../Model/SelectSnapchatProfile200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `setRedditPostFlair()`

```php
setRedditPostFlair($account_id, $set_reddit_post_flair_request): \Zernio\Model\UpdateYoutubeDefaultPlaylist200Response
```

Set Reddit post flair

Temporarily unavailable: Reddit has blocked third-party apps from its API, so this endpoint returns 503 `PLATFORM_DISABLED` until Reddit restores access. Reddit Ads is not affected.  Applies a flair to a post the connected account already published. Use the GET on this path to list the available `flairTemplateId` values for the subreddit.  Flair can also be set at submit time by passing `flairId` in `platformSpecificData` when creating the post. This endpoint is for changing it afterwards.  The subreddit must allow users to select their own post flair. Setting flair on another user's post requires moderator permissions, which Zernio does not request.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ID of the Reddit account that owns the post
$set_reddit_post_flair_request = {"subreddit":"webdev","postId":"t3_abc123","flairTemplateId":"a1b2c3d4-e5f6-7890-abcd-ef1234567890"}; // \Zernio\Model\SetRedditPostFlairRequest

try {
    $result = $apiInstance->setRedditPostFlair($account_id, $set_reddit_post_flair_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->setRedditPostFlair: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ID of the Reddit account that owns the post | |
| **set_reddit_post_flair_request** | [**\Zernio\Model\SetRedditPostFlairRequest**](../Model/SetRedditPostFlairRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateYoutubeDefaultPlaylist200Response**](../Model/UpdateYoutubeDefaultPlaylist200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `startMicrosoftAdminConsent()`

```php
startMicrosoftAdminConsent($account_id, $redirect_url): \Zernio\Model\StartMicrosoftAdminConsent200Response
```

Admin-consent link for a Microsoft tenant

Returns the Microsoft Entra admin-consent link for the app, so a tenant administrator can grant mail or calendar access.  Some Microsoft 365 tenants let no user grant mail or calendar access themselves. The API then answers 412 `admin_consent_required` with `details.adminConsentUrl`, a ready admin-consent link.  This endpoint mints a fresh one (each is valid for one hour) and lets you choose `redirectUrl`.  ### Flow  1. A tenant administrator opens the link and approves. 2. They are sent to `redirectUrl` with `adminConsent=granted&tenant=…` (or `adminConsent=denied&error=…`). 3. The grant is recorded on the account, and later requests succeed without a reconnect.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$redirect_url = 'redirect_url_example'; // string | Where to send the administrator afterwards.

try {
    $result = $apiInstance->startMicrosoftAdminConsent($account_id, $redirect_url);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->startMicrosoftAdminConsent: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **redirect_url** | **string**| Where to send the administrator afterwards. | [optional] |

### Return type

[**\Zernio\Model\StartMicrosoftAdminConsent200Response**](../Model/StartMicrosoftAdminConsent200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `testOAuthApp()`

```php
testOAuthApp($app_id): \Zernio\Model\CreateOAuthApp201Response
```

Check an OAuth app's keys

Checks the saved keys with the platform again and records the outcome in `status` and `lastError`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$app_id = 'app_id_example'; // string

try {
    $result = $apiInstance->testOAuthApp($app_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->testOAuthApp: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **app_id** | **string**|  | |

### Return type

[**\Zernio\Model\CreateOAuthApp201Response**](../Model/CreateOAuthApp201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateConnectCustomDomain()`

```php
updateConnectCustomDomain($domain_id, $update_connect_custom_domain_request): \Zernio\Model\CreateConnectCustomDomain201Response
```

Turn a custom domain on or off for connect

With `connectEnabled` true, new connect links open on the domain once it is active; with false they open on zernio.com again. Links already sent keep working. Requires the workspace settings permission (owner or admin).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$domain_id = 'domain_id_example'; // string | The custom domain's id.
$update_connect_custom_domain_request = new \Zernio\Model\UpdateConnectCustomDomainRequest(); // \Zernio\Model\UpdateConnectCustomDomainRequest

try {
    $result = $apiInstance->updateConnectCustomDomain($domain_id, $update_connect_custom_domain_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->updateConnectCustomDomain: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **domain_id** | **string**| The custom domain&#39;s id. | |
| **update_connect_custom_domain_request** | [**\Zernio\Model\UpdateConnectCustomDomainRequest**](../Model/UpdateConnectCustomDomainRequest.md)|  | |

### Return type

[**\Zernio\Model\CreateConnectCustomDomain201Response**](../Model/CreateConnectCustomDomain201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateConnectWelcomeScreen()`

```php
updateConnectWelcomeScreen($update_connect_welcome_screen_request): \Zernio\Model\ConnectWelcomeScreen
```

Save the welcome screen

Replaces the workspace's welcome screen settings: a field left out is cleared. Only the account owner or a full-access team member can save, and not with a profile-scoped API key. Parameters sent on a connect call still win over these values for that call.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$update_connect_welcome_screen_request = {"showByDefault":true,"brandName":"Acme","logoUrl":"https://acme.com/logo.png","theme":{"primaryColor":"#1D4ED8","cornerRadius":12}}; // \Zernio\Model\UpdateConnectWelcomeScreenRequest

try {
    $result = $apiInstance->updateConnectWelcomeScreen($update_connect_welcome_screen_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->updateConnectWelcomeScreen: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **update_connect_welcome_screen_request** | [**\Zernio\Model\UpdateConnectWelcomeScreenRequest**](../Model/UpdateConnectWelcomeScreenRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectWelcomeScreen**](../Model/ConnectWelcomeScreen.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateFacebookPage()`

```php
updateFacebookPage($account_id, $update_facebook_page_request): \Zernio\Model\UpdateFacebookPage200Response
```

Update Facebook page

Switch which Facebook Page is active for a connected account.  - `facebook` account: changes the Page posts publish to. - Facebook Login for Business `metaads` connection: changes the default Page ads run as (and the Page whose leads are ingested). - Classic `metaads` connection: has no default Page and answers 400. Pass `pageId` per ad on POST /v1/ads/create instead.  The Page must be in the list returned by GET (use refresh=true to pick up newly granted Pages).  Switching a `facebook` account to another Page permanently deletes what Zernio stored for the previous Page:  - Conversations and messages, and the contacts only this account had. - Synced posts and the follower history. - The account's place in its account groups. A group left empty is deleted.  Scheduled posts are kept, and publish to the new Page unless they set `pageId`.  Switching back does not restore it: Zernio can only import again what Facebook still returns. To keep both Pages, connect the second one as its own account ([pricing](https://docs.zernio.com/pricing/social#connected-accounts)).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$update_facebook_page_request = {"selectedPageId":"123456789012345"}; // \Zernio\Model\UpdateFacebookPageRequest

try {
    $result = $apiInstance->updateFacebookPage($account_id, $update_facebook_page_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->updateFacebookPage: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **update_facebook_page_request** | [**\Zernio\Model\UpdateFacebookPageRequest**](../Model/UpdateFacebookPageRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateFacebookPage200Response**](../Model/UpdateFacebookPage200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateGmbLocation()`

```php
updateGmbLocation($account_id, $update_gmb_location_request): \Zernio\Model\UpdateGmbLocation200Response
```

Update Google Business Profile location

Switch which Google Business Profile location is active for a connected account.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$update_gmb_location_request = {"selectedLocationId":"12345678901234567890","googleAccountId":"accounts/123456789"}; // \Zernio\Model\UpdateGmbLocationRequest

try {
    $result = $apiInstance->updateGmbLocation($account_id, $update_gmb_location_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->updateGmbLocation: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **update_gmb_location_request** | [**\Zernio\Model\UpdateGmbLocationRequest**](../Model/UpdateGmbLocationRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateGmbLocation200Response**](../Model/UpdateGmbLocation200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateLinkedInOrganization()`

```php
updateLinkedInOrganization($account_id, $update_linked_in_organization_request): \Zernio\Model\UpdateLinkedInOrganization200Response
```

Switch LinkedIn account type

Switch a LinkedIn account between personal profile and organization (company page) posting.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$update_linked_in_organization_request = {"accountType":"organization","selectedOrganization":{"id":"12345678","urn":"urn:li:organization:12345678","name":"Acme Corporation","vanityName":"acme-corp"}}; // \Zernio\Model\UpdateLinkedInOrganizationRequest

try {
    $result = $apiInstance->updateLinkedInOrganization($account_id, $update_linked_in_organization_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->updateLinkedInOrganization: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **update_linked_in_organization_request** | [**\Zernio\Model\UpdateLinkedInOrganizationRequest**](../Model/UpdateLinkedInOrganizationRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateLinkedInOrganization200Response**](../Model/UpdateLinkedInOrganization200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateOAuthApp()`

```php
updateOAuthApp($app_id, $update_o_auth_app_request): \Zernio\Model\CreateOAuthApp201Response
```

Update an OAuth app

Renames the app or rotates its secret.  A new secret is checked with the platform before it is saved, and takes effect for every account on the app at once; their tokens keep working.  The client ID cannot change: a different client ID is a different app, so add it and reconnect the accounts through it.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$app_id = 'app_id_example'; // string
$update_o_auth_app_request = new \Zernio\Model\UpdateOAuthAppRequest(); // \Zernio\Model\UpdateOAuthAppRequest

try {
    $result = $apiInstance->updateOAuthApp($app_id, $update_o_auth_app_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->updateOAuthApp: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **app_id** | **string**|  | |
| **update_o_auth_app_request** | [**\Zernio\Model\UpdateOAuthAppRequest**](../Model/UpdateOAuthAppRequest.md)|  | |

### Return type

[**\Zernio\Model\CreateOAuthApp201Response**](../Model/CreateOAuthApp201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateOrgConnection()`

```php
updateOrgConnection($org_connection_id, $update_org_connection_request): \Zernio\Model\CreateGoogleOrgConnection201Response
```

Update an organization connection

Changes the allowlist or the Google directory admin.  Mailboxes already added that a narrowed allowlist excludes answer `401` `reconnect_required` until it includes them again.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$org_connection_id = 'org_connection_id_example'; // string
$update_org_connection_request = new \Zernio\Model\UpdateOrgConnectionRequest(); // \Zernio\Model\UpdateOrgConnectionRequest

try {
    $result = $apiInstance->updateOrgConnection($org_connection_id, $update_org_connection_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->updateOrgConnection: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **org_connection_id** | **string**|  | |
| **update_org_connection_request** | [**\Zernio\Model\UpdateOrgConnectionRequest**](../Model/UpdateOrgConnectionRequest.md)|  | |

### Return type

[**\Zernio\Model\CreateGoogleOrgConnection201Response**](../Model/CreateGoogleOrgConnection201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updatePinterestBoards()`

```php
updatePinterestBoards($account_id, $update_pinterest_boards_request): \Zernio\Model\ConnectBlueskyCredentials200Response
```

Set default Pinterest board

Sets the default board used when publishing pins for this account.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$update_pinterest_boards_request = {"defaultBoardId":"123456789012345678","defaultBoardName":"Marketing Ideas"}; // \Zernio\Model\UpdatePinterestBoardsRequest

try {
    $result = $apiInstance->updatePinterestBoards($account_id, $update_pinterest_boards_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->updatePinterestBoards: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **update_pinterest_boards_request** | [**\Zernio\Model\UpdatePinterestBoardsRequest**](../Model/UpdatePinterestBoardsRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectBlueskyCredentials200Response**](../Model/ConnectBlueskyCredentials200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateRedditSubreddits()`

```php
updateRedditSubreddits($account_id, $update_reddit_subreddits_request): \Zernio\Model\UpdateYoutubeDefaultPlaylist200Response
```

Set default subreddit

Temporarily unavailable: Reddit has blocked third-party apps from its API, so this endpoint returns 503 `PLATFORM_DISABLED` until Reddit restores access. Reddit Ads is not affected.  Sets the default subreddit used when publishing posts for this Reddit account.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$update_reddit_subreddits_request = {"defaultSubreddit":"marketing"}; // \Zernio\Model\UpdateRedditSubredditsRequest

try {
    $result = $apiInstance->updateRedditSubreddits($account_id, $update_reddit_subreddits_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->updateRedditSubreddits: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **update_reddit_subreddits_request** | [**\Zernio\Model\UpdateRedditSubredditsRequest**](../Model/UpdateRedditSubredditsRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateYoutubeDefaultPlaylist200Response**](../Model/UpdateYoutubeDefaultPlaylist200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateYoutubeDefaultPlaylist()`

```php
updateYoutubeDefaultPlaylist($account_id, $update_youtube_default_playlist_request): \Zernio\Model\UpdateYoutubeDefaultPlaylist200Response
```

Set default YouTube playlist

Sets the default playlist used when publishing videos for this account. When a post does not specify a playlistId, the default playlist is not automatically used (it is stored for client-side convenience).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$update_youtube_default_playlist_request = {"defaultPlaylistId":"PLxxxxxxxxxxxxx","defaultPlaylistName":"Tutorials"}; // \Zernio\Model\UpdateYoutubeDefaultPlaylistRequest

try {
    $result = $apiInstance->updateYoutubeDefaultPlaylist($account_id, $update_youtube_default_playlist_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->updateYoutubeDefaultPlaylist: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **update_youtube_default_playlist_request** | [**\Zernio\Model\UpdateYoutubeDefaultPlaylistRequest**](../Model/UpdateYoutubeDefaultPlaylistRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateYoutubeDefaultPlaylist200Response**](../Model/UpdateYoutubeDefaultPlaylist200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `verifyConnectCustomDomain()`

```php
verifyConnectCustomDomain($domain_id): \Zernio\Model\CreateConnectCustomDomain201Response
```

Check a custom domain's DNS records now

Looks for the DNS records right away instead of waiting for the hourly check, and asks the certificate authority to validate again. Calls within 30 seconds of the last check answer that check.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$domain_id = 'domain_id_example'; // string | The custom domain's id.

try {
    $result = $apiInstance->verifyConnectCustomDomain($domain_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->verifyConnectCustomDomain: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **domain_id** | **string**| The custom domain&#39;s id. | |

### Return type

[**\Zernio\Model\CreateConnectCustomDomain201Response**](../Model/CreateConnectCustomDomain201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `verifyOrgConnection()`

```php
verifyOrgConnection($org_connection_id, $verify_org_connection_request): \Zernio\Model\CreateGoogleOrgConnection201Response
```

Verify an organization connection

Checks the administrator's grant and activates the connection.  Google: the domain's TXT record and a token for `email` with every delegated scope. Microsoft: a tenant token carrying every application permission the areas need.  `409` `org_grant_incomplete` says what is still missing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$org_connection_id = 'org_connection_id_example'; // string
$verify_org_connection_request = new \Zernio\Model\VerifyOrgConnectionRequest(); // \Zernio\Model\VerifyOrgConnectionRequest

try {
    $result = $apiInstance->verifyOrgConnection($org_connection_id, $verify_org_connection_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->verifyOrgConnection: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **org_connection_id** | **string**|  | |
| **verify_org_connection_request** | [**\Zernio\Model\VerifyOrgConnectionRequest**](../Model/VerifyOrgConnectionRequest.md)|  | [optional] |

### Return type

[**\Zernio\Model\CreateGoogleOrgConnection201Response**](../Model/CreateGoogleOrgConnection201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `voteRedditThing()`

```php
voteRedditThing($account_id, $vote_reddit_thing_request): \Zernio\Model\UpdateYoutubeDefaultPlaylist200Response
```

Vote on a Reddit post or comment

Temporarily unavailable: Reddit has blocked third-party apps from its API, so this endpoint returns 503 `PLATFORM_DISABLED` until Reddit restores access. Reddit Ads is not affected.  Cast, change, or clear the connected account's vote on a Reddit post or comment.  ### Reddit requires that votes be cast by humans  Reddit's API terms permit a client to proxy a human's action one-for-one, and prohibit a bot from deciding how to vote or from amplifying a human's vote.  Call this endpoint only in direct response to an explicit action by the account owner. Automated or agent-decided voting is vote manipulation and puts API access at risk.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConnectApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ID of the Reddit account casting the vote
$vote_reddit_thing_request = {"thingId":"t3_abc123","direction":1}; // \Zernio\Model\VoteRedditThingRequest

try {
    $result = $apiInstance->voteRedditThing($account_id, $vote_reddit_thing_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConnectApi->voteRedditThing: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ID of the Reddit account casting the vote | |
| **vote_reddit_thing_request** | [**\Zernio\Model\VoteRedditThingRequest**](../Model/VoteRedditThingRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateYoutubeDefaultPlaylist200Response**](../Model/UpdateYoutubeDefaultPlaylist200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
