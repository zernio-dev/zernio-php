# Zernio\AdCreativesApi



All URIs are relative to https://zernio.com/api, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**approvePartnershipCreator()**](AdCreativesApi.md#approvePartnershipCreator) | **POST** /v1/ads/partnership-approved-creators | Approve a creator |
| [**checkPartnershipApprovedCreators()**](AdCreativesApi.md#checkPartnershipApprovedCreators) | **GET** /v1/ads/partnership-approved-creators | Check approved creators |
| [**createAdCreative()**](AdCreativesApi.md#createAdCreative) | **POST** /v1/ads/creatives | Create a standalone creative |
| [**createPartnershipAdCode()**](AdCreativesApi.md#createPartnershipAdCode) | **POST** /v1/ads/partnership-ad-codes | Create a partnership ad code |
| [**deleteAdCreative()**](AdCreativesApi.md#deleteAdCreative) | **DELETE** /v1/ads/creatives/{creativeId} | Delete a creative |
| [**deleteAdVideo()**](AdCreativesApi.md#deleteAdVideo) | **DELETE** /v1/ads/videos/{videoId} | Delete an ad video |
| [**deletePartnershipAdCode()**](AdCreativesApi.md#deletePartnershipAdCode) | **DELETE** /v1/ads/partnership-ad-codes | Delete a partnership ad code |
| [**generateAdPreviews()**](AdCreativesApi.md#generateAdPreviews) | **POST** /v1/ads/preview | Render pre-create ad previews |
| [**getAdCreative()**](AdCreativesApi.md#getAdCreative) | **GET** /v1/ads/creatives/{creativeId} | Creative details |
| [**getAdMedia()**](AdCreativesApi.md#getAdMedia) | **GET** /v1/ads/{adId}/media | Direct video and image URLs for an ad |
| [**getAdPreviews()**](AdCreativesApi.md#getAdPreviews) | **GET** /v1/ads/{adId}/preview | Render previews of an existing ad |
| [**getAdVideoStatus()**](AdCreativesApi.md#getAdVideoStatus) | **GET** /v1/ads/videos/{videoId} | Get ad video processing status |
| [**listAdCreatives()**](AdCreativesApi.md#listAdCreatives) | **GET** /v1/ads/creatives | Creative library |
| [**listAdImages()**](AdCreativesApi.md#listAdImages) | **GET** /v1/ads/images | Ad image library |
| [**listAdVideos()**](AdCreativesApi.md#listAdVideos) | **GET** /v1/ads/videos | Ad video library |
| [**listAdsTikTokIdentities()**](AdCreativesApi.md#listAdsTikTokIdentities) | **GET** /v1/ads/tiktok-identities | List TikTok ad identities |
| [**listPartnershipAdContent()**](AdCreativesApi.md#listPartnershipAdContent) | **GET** /v1/ads/partnership-content | List partnership ad content |
| [**listPartnershipAdPermissions()**](AdCreativesApi.md#listPartnershipAdPermissions) | **GET** /v1/ads/partnership-permissions | List partnership permissions |
| [**listPartnershipBoostAccess()**](AdCreativesApi.md#listPartnershipBoostAccess) | **GET** /v1/ads/partnership-boost-access | List brands allowed to boost a post |
| [**listPartnershipCreatorPosts()**](AdCreativesApi.md#listPartnershipCreatorPosts) | **GET** /v1/ads/partnership-creator-posts | List creator posts |
| [**removePartnershipApprovedCreator()**](AdCreativesApi.md#removePartnershipApprovedCreator) | **DELETE** /v1/ads/partnership-approved-creators | Remove an approved creator |
| [**setPartnershipAdPermission()**](AdCreativesApi.md#setPartnershipAdPermission) | **POST** /v1/ads/partnership-permissions | Set partnership permission |
| [**setPartnershipBoostAccess()**](AdCreativesApi.md#setPartnershipBoostAccess) | **POST** /v1/ads/partnership-boost-access | Allow or stop a brand boosting a post |
| [**updateAdCreative()**](AdCreativesApi.md#updateAdCreative) | **PUT** /v1/ads/creatives/{creativeId} | Rename a creative |
| [**uploadAdImage()**](AdCreativesApi.md#uploadAdImage) | **POST** /v1/ads/images | Upload an ad image from base64 |
| [**uploadAdVideo()**](AdCreativesApi.md#uploadAdVideo) | **POST** /v1/ads/videos | Upload an ad video |


## `approvePartnershipCreator()`

```php
approvePartnershipCreator($approve_partnership_creator_request): \Zernio\Model\ApprovePartnershipCreator201Response
```

Approve a creator

Adds a creator to your Instagram account's approved creators list, so they can tag your brand in branded content (private beta).  Requires instagram_branded_content_brand permission.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCreativesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$approve_partnership_creator_request = {"accountId":"507f1f77bcf86cd799439011","creatorUsername":"example_creator"}; // \Zernio\Model\ApprovePartnershipCreatorRequest

try {
    $result = $apiInstance->approvePartnershipCreator($approve_partnership_creator_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCreativesApi->approvePartnershipCreator: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **approve_partnership_creator_request** | [**\Zernio\Model\ApprovePartnershipCreatorRequest**](../Model/ApprovePartnershipCreatorRequest.md)|  | |

### Return type

[**\Zernio\Model\ApprovePartnershipCreator201Response**](../Model/ApprovePartnershipCreator201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `checkPartnershipApprovedCreators()`

```php
checkPartnershipApprovedCreators($account_id, $creator_usernames): \Zernio\Model\CheckPartnershipApprovedCreators200Response
```

Check approved creators

Tells which of the given creators are on your Instagram account's approved creators list, the creators allowed to tag your brand in branded content (private beta).  Instagram answers only about the creators you name, so the whole list cannot be read. A creator Instagram cannot find (private, personal or nonexistent account) comes back with a null id. Requires instagram_branded_content_brand permission.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCreativesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio SocialAccount ID.
$creator_usernames = 'creator_usernames_example'; // string | Comma-separated creator usernames, between 1 and 25.

try {
    $result = $apiInstance->checkPartnershipApprovedCreators($account_id, $creator_usernames);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCreativesApi->checkPartnershipApprovedCreators: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio SocialAccount ID. | |
| **creator_usernames** | **string**| Comma-separated creator usernames, between 1 and 25. | |

### Return type

[**\Zernio\Model\CheckPartnershipApprovedCreators200Response**](../Model/CheckPartnershipApprovedCreators200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createAdCreative()`

```php
createAdCreative($create_ad_creative_request): \Zernio\Model\AdWriteValidation
```

Create a standalone creative

Creates a reusable Meta creative from an image or carousel without creating an ad, ready to attach to ads later.  The creative goes in the library WITHOUT an ad, reusable on the create endpoints via `existingCreativeId`.  ### Source  Provide exactly one of:  - `imageUrl` (uploaded server-side) - `imageHash` (from POST /v1/ads/images or the library list) - `carouselCards` (2-10 hand-built cards)  ### Other fields  - The Page (and linked Instagram account, when present) is resolved from `accountId` as the story actor. `instagramAccountId` overrides the Instagram account. - `creativeFeatures` configures Advantage+ enhancements. - `promotion` is not supported and any object is rejected with 400.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCreativesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_ad_creative_request = {"accountId":"69fc524892b3d8e85f893e73","adAccountId":"act_123456789","headline":"Save on your next order","body":"Use SAVE20 at checkout.","linkUrl":"https://example.com/shop","imageUrl":"https://example.com/ad.jpg","creativeFeatures":{"auto_promotion_tag":"OPT_OUT"}}; // \Zernio\Model\CreateAdCreativeRequest

try {
    $result = $apiInstance->createAdCreative($create_ad_creative_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCreativesApi->createAdCreative: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_ad_creative_request** | [**\Zernio\Model\CreateAdCreativeRequest**](../Model/CreateAdCreativeRequest.md)|  | |

### Return type

[**\Zernio\Model\AdWriteValidation**](../Model/AdWriteValidation.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createPartnershipAdCode()`

```php
createPartnershipAdCode($create_partnership_ad_code_request): \Zernio\Model\CreatePartnershipAdCode201Response
```

Create a partnership ad code

Creates a partnership ad code for one of the creator's Instagram posts (private beta).  The creator shares the code with a brand, which can then run the post as a Partnership Ad. Instagram shows the code only when it is created. Requires instagram_branded_content_creator permission.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCreativesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_partnership_ad_code_request = {"accountId":"507f1f77bcf86cd799439011","mediaId":"17900000000000000"}; // \Zernio\Model\CreatePartnershipAdCodeRequest

try {
    $result = $apiInstance->createPartnershipAdCode($create_partnership_ad_code_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCreativesApi->createPartnershipAdCode: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_partnership_ad_code_request** | [**\Zernio\Model\CreatePartnershipAdCodeRequest**](../Model/CreatePartnershipAdCodeRequest.md)|  | |

### Return type

[**\Zernio\Model\CreatePartnershipAdCode201Response**](../Model/CreatePartnershipAdCode201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteAdCreative()`

```php
deleteAdCreative($creative_id, $account_id, $stage): \Zernio\Model\DeleteAdCreative200Response
```

Delete a creative

Deletes a Meta creative from the library, which Meta only allows when no ad uses it.  Meta only allows deleting creatives not referenced by any ad; otherwise its 400 surfaces verbatim.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCreativesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$creative_id = 'creative_id_example'; // string | Platform creative id
$account_id = 'account_id_example'; // string | Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token.
$stage = True; // bool | Send true to store this write as a staged change instead of applying it. The response is `202` with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later.

try {
    $result = $apiInstance->deleteAdCreative($creative_id, $account_id, $stage);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCreativesApi->deleteAdCreative: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **creative_id** | **string**| Platform creative id | |
| **account_id** | **string**| Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token. | |
| **stage** | **bool**| Send true to store this write as a staged change instead of applying it. The response is &#x60;202&#x60; with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later. | [optional] |

### Return type

[**\Zernio\Model\DeleteAdCreative200Response**](../Model/DeleteAdCreative200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteAdVideo()`

```php
deleteAdVideo($video_id, $account_id, $ad_account_id, $stage): \Zernio\Model\DeleteAdVideo200Response
```

Delete an ad video

Removes a video from a Meta ad account's video library.  Meta's canonical `DELETE /{video_id}` fails with code 10 / subcode 1363055 for videos uploaded via `/act_X/advideos`, even with `ads_management`.  This endpoint uses the working account-scoped shape `DELETE /act_X/advideos?video_id=<id>` and returns Meta's `{success: true}` verbatim.  Deleting a video that lives in a different ad account, or that Meta has already removed, returns Meta's error verbatim as a 4xx.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCreativesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$video_id = 'video_id_example'; // string | Meta ad video id (numeric).
$account_id = 'account_id_example'; // string | Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token.
$ad_account_id = 'ad_account_id_example'; // string | Meta ad account id (act_<n>) that owns the video.
$stage = True; // bool | Send true to store this write as a staged change instead of applying it. The response is `202` with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later.

try {
    $result = $apiInstance->deleteAdVideo($video_id, $account_id, $ad_account_id, $stage);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCreativesApi->deleteAdVideo: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **video_id** | **string**| Meta ad video id (numeric). | |
| **account_id** | **string**| Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token. | |
| **ad_account_id** | **string**| Meta ad account id (act_&lt;n&gt;) that owns the video. | |
| **stage** | **bool**| Send true to store this write as a staged change instead of applying it. The response is &#x60;202&#x60; with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later. | [optional] |

### Return type

[**\Zernio\Model\DeleteAdVideo200Response**](../Model/DeleteAdVideo200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deletePartnershipAdCode()`

```php
deletePartnershipAdCode($account_id, $media_id): \Zernio\Model\DeletePartnershipAdCode200Response
```

Delete a partnership ad code

Deletes the partnership ad code of one of the creator's Instagram posts, so brands can no longer use it for new ads (private beta).  Requires instagram_branded_content_creator permission.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCreativesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio SocialAccount ID.
$media_id = 'media_id_example'; // string | Instagram media ID of one of the creator account posts.

try {
    $result = $apiInstance->deletePartnershipAdCode($account_id, $media_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCreativesApi->deletePartnershipAdCode: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio SocialAccount ID. | |
| **media_id** | **string**| Instagram media ID of one of the creator account posts. | |

### Return type

[**\Zernio\Model\DeletePartnershipAdCode200Response**](../Model/DeletePartnershipAdCode200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `generateAdPreviews()`

```php
generateAdPreviews($generate_ad_previews_request): \Zernio\Model\GenerateAdPreviews200Response
```

Render pre-create ad previews

Shows how a Meta creative will look in each placement before you create the ad, as embeddable previews.  Renders how a creative would look per placement BEFORE any ad exists. Provide exactly one creative source: `creativeSpec` renders via Meta's `/generatepreviews`, `existingCreativeId` via Meta's `/{creative_id}/previews`. Each preview is an HTML `<iframe>` snippet embeddable directly. Unknown `formats` values return Meta's 400 verbatim.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCreativesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$generate_ad_previews_request = new \Zernio\Model\GenerateAdPreviewsRequest(); // \Zernio\Model\GenerateAdPreviewsRequest

try {
    $result = $apiInstance->generateAdPreviews($generate_ad_previews_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCreativesApi->generateAdPreviews: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **generate_ad_previews_request** | [**\Zernio\Model\GenerateAdPreviewsRequest**](../Model/GenerateAdPreviewsRequest.md)|  | |

### Return type

[**\Zernio\Model\GenerateAdPreviews200Response**](../Model/GenerateAdPreviews200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAdCreative()`

```php
getAdCreative($creative_id, $account_id, $fields, $thumbnail_width, $thumbnail_height): \Zernio\Model\GetAdCreative200Response
```

Creative details

Shows the details of one Meta creative, such as its content, status and thumbnail.  One creative's details, verbatim from Meta. `fields` is a raw-passthrough override of the default projection.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCreativesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$creative_id = 'creative_id_example'; // string | Platform creative id
$account_id = 'account_id_example'; // string | Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token.
$fields = id,name,status,object_story_spec{page_id,link_data{link,message}}; // string | Comma-separated Graph field override. Supports nested {} projections and Graph field modifiers, so a nested edge can be paged explicitly: without a .limit() modifier the expansion runs at the Meta default page size and the tail is dropped silently.
$thumbnail_width = 600; // int | Width in pixels of the `thumbnail_url` rendering, forwarded to Meta as `thumbnail_width`. Without it Meta returns a 64x64 thumbnail.
$thumbnail_height = 600; // int | Height in pixels of the `thumbnail_url` rendering, forwarded to Meta as `thumbnail_height`. Without it Meta returns a 64x64 thumbnail.

try {
    $result = $apiInstance->getAdCreative($creative_id, $account_id, $fields, $thumbnail_width, $thumbnail_height);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCreativesApi->getAdCreative: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **creative_id** | **string**| Platform creative id | |
| **account_id** | **string**| Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token. | |
| **fields** | **string**| Comma-separated Graph field override. Supports nested {} projections and Graph field modifiers, so a nested edge can be paged explicitly: without a .limit() modifier the expansion runs at the Meta default page size and the tail is dropped silently. | [optional] |
| **thumbnail_width** | **int**| Width in pixels of the &#x60;thumbnail_url&#x60; rendering, forwarded to Meta as &#x60;thumbnail_width&#x60;. Without it Meta returns a 64x64 thumbnail. | [optional] |
| **thumbnail_height** | **int**| Height in pixels of the &#x60;thumbnail_url&#x60; rendering, forwarded to Meta as &#x60;thumbnail_height&#x60;. Without it Meta returns a 64x64 thumbnail. | [optional] |

### Return type

[**\Zernio\Model\GetAdCreative200Response**](../Model/GetAdCreative200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAdMedia()`

```php
getAdMedia($ad_id, $account_id): \Zernio\Model\GetAdMedia200Response
```

Direct video and image URLs for an ad

Returns fresh, short-lived download links for every image and video a Meta ad uses, including the original media of a boosted Instagram post.  The direct signed URLs cover every video and image asset used by the ad's live creative, normalised across shapes:  - single image/video - carousel - Reels/Story (`object_story_spec.video_data`) - dynamic creative (`asset_feed_spec`)  Video items include Meta's poster thumbnail and the video's Meta id when available.  ### Boosted Instagram posts  Creatives with no image of their own return the original post's media: the image, the video with its cover as `thumbnailUrl`, or every child of a carousel post with `index`.  When the connection cannot read the Instagram post, the item is a 1080px rendering of the creative instead.  ### URL lifetime  This endpoint reads Meta live rather than the stored creative blob, because Meta's signed fbcdn URLs carry an `oe=<hex>` expiration (image_url ~24 h, video source ~12 d).  Treat URLs as short-lived: re-fetch this endpoint before serving or downloading assets instead of caching URLs beyond that window.  **Meta ads that are not synced yet.** Pass `accountId` with a Meta platform ad id that is not in Zernio's store to read its media live through that connection; the response carries `synced: false`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCreativesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$ad_id = 'ad_id_example'; // string | Zernio ad id (24-char hex) or platform ad id.
$account_id = 'account_id_example'; // string | Meta only. A Zernio connection id (Meta Ads or Facebook connection) used when `{adId}` is a Meta ad not in Zernio's synced store, e.g. an Ads Manager ad on an ad account reached only through a Facebook connection.  The ad is then read live from Meta through that connection, and the response carries `synced: false`. Ads Meta reports as DELETED are returned too, with their status.  Same rules as GET /v1/ads/campaigns/{campaignId}:  - Connection on a profile the API key cannot access: 404. - Ad on an ad account outside the connection's selected ad accounts: 403 `ad_account_not_selected`. - Id Meta cannot read through the connection, or not an ad (e.g. a campaign or ad set id): 404 `ad_not_found`. - Connection that is not Meta: 501.  Ignored when the ad is in the store (its own connection is used). Without it, an unsynced ad answers 404 `ad_not_found`. Writes (PUT, DELETE, status) still need the ad in the store.

try {
    $result = $apiInstance->getAdMedia($ad_id, $account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCreativesApi->getAdMedia: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **ad_id** | **string**| Zernio ad id (24-char hex) or platform ad id. | |
| **account_id** | **string**| Meta only. A Zernio connection id (Meta Ads or Facebook connection) used when &#x60;{adId}&#x60; is a Meta ad not in Zernio&#39;s synced store, e.g. an Ads Manager ad on an ad account reached only through a Facebook connection.  The ad is then read live from Meta through that connection, and the response carries &#x60;synced: false&#x60;. Ads Meta reports as DELETED are returned too, with their status.  Same rules as GET /v1/ads/campaigns/{campaignId}:  - Connection on a profile the API key cannot access: 404. - Ad on an ad account outside the connection&#39;s selected ad accounts: 403 &#x60;ad_account_not_selected&#x60;. - Id Meta cannot read through the connection, or not an ad (e.g. a campaign or ad set id): 404 &#x60;ad_not_found&#x60;. - Connection that is not Meta: 501.  Ignored when the ad is in the store (its own connection is used). Without it, an unsynced ad answers 404 &#x60;ad_not_found&#x60;. Writes (PUT, DELETE, status) still need the ad in the store. | [optional] |

### Return type

[**\Zernio\Model\GetAdMedia200Response**](../Model/GetAdMedia200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAdPreviews()`

```php
getAdPreviews($ad_id, $account_id, $formats, $product_item_ids): \Zernio\Model\GetAdPreviews200Response
```

Render previews of an existing ad

Shows how an existing Meta, LinkedIn, Pinterest or X ad looks, as embeddable previews.  Each preview's `html` is an `<iframe>` snippet you can embed directly. Each network renders it with its own preview API:  | Network | Platform API | `format` values | Notes | |---|---|---|---| | Meta | `/{ad_id}/previews` | the `formats` you ask for (Meta `ad_format`) | Unknown `formats` values return Meta's 400 verbatim. | | LinkedIn | `/rest/adPreviews` (`q=creative`) | `{placementName}_{contentPresentationType}`, e.g. `FEED_DESKTOP_WEBSITE`, `FEED_MOBILE_WEBSITE` | One preview per placement. The iframes expire after 3 hours. | | Pinterest | `/ad_accounts/{id}/ad_previews`, from the ad's Pin | `PIN` | `url` carries the preview page, which expires after 7 days. | | X | `/accounts/{id}/tweet_previews`, from the promoted post | `TWEET` | |  `formats` applies to Meta only; LinkedIn, Pinterest and X ignore it. Other ad networks (Google, TikTok, ...) answer 501.  **Meta ads that are not synced yet.** Pass `accountId` with a Meta platform ad id that is not in Zernio's store to render it live through that connection; the response carries `synced: false`. LinkedIn, Pinterest and X ads must be in Zernio's store.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCreativesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$ad_id = 'ad_id_example'; // string | Zernio ad id (24-char hex), or a numeric Meta, LinkedIn or Pinterest platform ad id. X ads take the Zernio id.
$account_id = 'account_id_example'; // string | Meta only. A Zernio connection id (Meta Ads or Facebook connection) used when `{adId}` is a Meta ad not in Zernio's synced store, e.g. an Ads Manager ad on an ad account reached only through a Facebook connection.  The ad is then read live from Meta through that connection, and the response carries `synced: false`. Ads Meta reports as DELETED are returned too, with their status.  Same rules as GET /v1/ads/campaigns/{campaignId}:  - Connection on a profile the API key cannot access: 404. - Ad on an ad account outside the connection's selected ad accounts: 403 `ad_account_not_selected`. - Id Meta cannot read through the connection, or not an ad (e.g. a campaign or ad set id): 404 `ad_not_found`. - Connection that is not Meta: 501.  Ignored when the ad is in the store (its own connection is used). Without it, an unsynced ad answers 404 `ad_not_found`. Writes (PUT, DELETE, status) still need the ad in the store.
$formats = 'formats_example'; // string | Meta only. Comma-separated Meta ad_format values (max 10), one preview per format. Defaults to DESKTOP_FEED_STANDARD.
$product_item_ids = 'product_item_ids_example'; // string | Meta only. Comma-separated Meta catalog product item ids or `catalog_id:base64url(retailer_id)` values (max 50) to render in a catalog ad, forwarded as Meta's `product_item_ids`. Without it Meta picks products from the ad's product set.

try {
    $result = $apiInstance->getAdPreviews($ad_id, $account_id, $formats, $product_item_ids);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCreativesApi->getAdPreviews: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **ad_id** | **string**| Zernio ad id (24-char hex), or a numeric Meta, LinkedIn or Pinterest platform ad id. X ads take the Zernio id. | |
| **account_id** | **string**| Meta only. A Zernio connection id (Meta Ads or Facebook connection) used when &#x60;{adId}&#x60; is a Meta ad not in Zernio&#39;s synced store, e.g. an Ads Manager ad on an ad account reached only through a Facebook connection.  The ad is then read live from Meta through that connection, and the response carries &#x60;synced: false&#x60;. Ads Meta reports as DELETED are returned too, with their status.  Same rules as GET /v1/ads/campaigns/{campaignId}:  - Connection on a profile the API key cannot access: 404. - Ad on an ad account outside the connection&#39;s selected ad accounts: 403 &#x60;ad_account_not_selected&#x60;. - Id Meta cannot read through the connection, or not an ad (e.g. a campaign or ad set id): 404 &#x60;ad_not_found&#x60;. - Connection that is not Meta: 501.  Ignored when the ad is in the store (its own connection is used). Without it, an unsynced ad answers 404 &#x60;ad_not_found&#x60;. Writes (PUT, DELETE, status) still need the ad in the store. | [optional] |
| **formats** | **string**| Meta only. Comma-separated Meta ad_format values (max 10), one preview per format. Defaults to DESKTOP_FEED_STANDARD. | [optional] |
| **product_item_ids** | **string**| Meta only. Comma-separated Meta catalog product item ids or &#x60;catalog_id:base64url(retailer_id)&#x60; values (max 50) to render in a catalog ad, forwarded as Meta&#39;s &#x60;product_item_ids&#x60;. Without it Meta picks products from the ad&#39;s product set. | [optional] |

### Return type

[**\Zernio\Model\GetAdPreviews200Response**](../Model/GetAdPreviews200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAdVideoStatus()`

```php
getAdVideoStatus($video_id, $account_id, $ad_account_id): \Zernio\Model\GetAdVideoStatus200Response
```

Get ad video processing status

Checks whether an uploaded Meta ad video has finished processing and is ready to use in an ad.  Reads a video's processing state live from Meta (`GET /{video-id}?fields=status`). Poll this after `POST /v1/ads/videos` with `async: true` until `status` is `ready`; the video is only usable as `video.id` on the create endpoints from then on.  `status` is normalised: `ready`, `error` (Meta's `error` or `expired`), and `processing` for every other Meta state. `platformStatus` carries Meta's raw `video_status` and `processingProgress` Meta's 0-100 percentage when it reports one. Polling every 5 to 10 seconds is plenty.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCreativesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$video_id = 'video_id_example'; // string | Meta ad video id (numeric).
$account_id = 'account_id_example'; // string | Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token.
$ad_account_id = 'ad_account_id_example'; // string | Meta ad account id (act_<n>) the video was uploaded to.

try {
    $result = $apiInstance->getAdVideoStatus($video_id, $account_id, $ad_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCreativesApi->getAdVideoStatus: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **video_id** | **string**| Meta ad video id (numeric). | |
| **account_id** | **string**| Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token. | |
| **ad_account_id** | **string**| Meta ad account id (act_&lt;n&gt;) the video was uploaded to. | |

### Return type

[**\Zernio\Model\GetAdVideoStatus200Response**](../Model/GetAdVideoStatus200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listAdCreatives()`

```php
listAdCreatives($account_id, $ad_account_id, $fields, $limit, $after): \Zernio\Model\ListAdCreatives200Response
```

Creative library

Lists the creatives saved in a Meta ad account so you can reuse one in a new ad.  Lists the ad account's creative library (Meta's `/act_X/adcreatives`), rows returned verbatim. The default projection covers id, name, status, object type, thumbnail, object_story_spec / asset_feed_spec and url_tags; `fields` is a raw-passthrough override. Any creative id here is reusable on the create endpoints via `existingCreativeId`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCreativesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token.
$ad_account_id = 'ad_account_id_example'; // string | Meta ad account id (act_<n>).
$fields = id,name,status,object_story_spec{page_id,link_data{link,message}}; // string | Comma-separated Graph field override. Supports nested {} projections and Graph field modifiers, so a nested edge can be paged explicitly: without a .limit() modifier the expansion runs at the Meta default page size and the tail is dropped silently.
$limit = 25; // int | Rows per page
$after = 'after_example'; // string | Cursor from paging.after of the previous page.

try {
    $result = $apiInstance->listAdCreatives($account_id, $ad_account_id, $fields, $limit, $after);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCreativesApi->listAdCreatives: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token. | |
| **ad_account_id** | **string**| Meta ad account id (act_&lt;n&gt;). | |
| **fields** | **string**| Comma-separated Graph field override. Supports nested {} projections and Graph field modifiers, so a nested edge can be paged explicitly: without a .limit() modifier the expansion runs at the Meta default page size and the tail is dropped silently. | [optional] |
| **limit** | **int**| Rows per page | [optional] [default to 25] |
| **after** | **string**| Cursor from paging.after of the previous page. | [optional] |

### Return type

[**\Zernio\Model\ListAdCreatives200Response**](../Model/ListAdCreatives200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listAdImages()`

```php
listAdImages($account_id, $ad_account_id, $fields, $limit, $after): \Zernio\Model\ListAdImages200Response
```

Ad image library

Lists the images in a Meta ad account's library so you can reuse one in a creative.  Lists the ad account's image library (Meta's `/act_X/adimages`), rows returned verbatim. The default projection covers hash, url, name, dimensions and status; `fields` is a raw-passthrough override. Any `hash` here is reusable wherever Meta accepts `image_hash` (e.g. `imageHash` on POST /v1/ads/creatives).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCreativesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token.
$ad_account_id = 'ad_account_id_example'; // string | Meta ad account id (act_<n>).
$fields = hash,url,name,width,height,status; // string | Comma-separated Graph field override. Supports nested {} projections and Graph field modifiers, so a nested edge can be paged explicitly: without a .limit() modifier the expansion runs at the Meta default page size and the tail is dropped silently.
$limit = 25; // int | Rows per page
$after = 'after_example'; // string | Cursor from paging.after of the previous page.

try {
    $result = $apiInstance->listAdImages($account_id, $ad_account_id, $fields, $limit, $after);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCreativesApi->listAdImages: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token. | |
| **ad_account_id** | **string**| Meta ad account id (act_&lt;n&gt;). | |
| **fields** | **string**| Comma-separated Graph field override. Supports nested {} projections and Graph field modifiers, so a nested edge can be paged explicitly: without a .limit() modifier the expansion runs at the Meta default page size and the tail is dropped silently. | [optional] |
| **limit** | **int**| Rows per page | [optional] [default to 25] |
| **after** | **string**| Cursor from paging.after of the previous page. | [optional] |

### Return type

[**\Zernio\Model\ListAdImages200Response**](../Model/ListAdImages200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listAdVideos()`

```php
listAdVideos($account_id, $ad_account_id, $fields, $limit, $after): \Zernio\Model\ListAdVideos200Response
```

Ad video library

Lists the videos in a Meta ad account's library, including ones uploaded elsewhere, so you can reuse one across ads.  It lists the ad account's video library (Meta's `/act_X/advideos`), rows returned verbatim. The default projection covers id, title, status, poster frames, length and `source` (the playable MP4). `fields` is a raw-passthrough override.  Any `id` here is reusable as `video.id` on the create endpoints, so N ads that differ only in copy share one upload.  ### Previewing with `source`  `source` lets you PLAY a video before picking it, which a poster frame alone can't settle when several videos share a first frame.  It is a signed CDN URL that EXPIRES, so treat it as good for preview at selection time only. Never persist it; re-list to get a fresh one.  ### Videos uploaded elsewhere  This is the only way to reach a video uploaded OUTSIDE Zernio (Ads Manager, another tool). Videos we uploaded also come back as `creative.videoId` on GET /v1/ads.  ### Readiness and uploads  Meta transcodes asynchronously, so a row is only usable once `status.video_status` reads `ready`.  Upload a new video via POST /v1/ads/videos, or inline via `video.url` on POST /v1/ads/create.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCreativesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token.
$ad_account_id = 'ad_account_id_example'; // string | Meta ad account id (act_<n>).
$fields = id,title,status,thumbnails,length; // string | Comma-separated Graph field override. Supports nested {} projections and Graph field modifiers, so a nested edge can be paged explicitly: without a .limit() modifier the expansion runs at the Meta default page size and the tail is dropped silently.
$limit = 25; // int | Rows per page
$after = 'after_example'; // string | Cursor from paging.after of the previous page.

try {
    $result = $apiInstance->listAdVideos($account_id, $ad_account_id, $fields, $limit, $after);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCreativesApi->listAdVideos: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token. | |
| **ad_account_id** | **string**| Meta ad account id (act_&lt;n&gt;). | |
| **fields** | **string**| Comma-separated Graph field override. Supports nested {} projections and Graph field modifiers, so a nested edge can be paged explicitly: without a .limit() modifier the expansion runs at the Meta default page size and the tail is dropped silently. | [optional] |
| **limit** | **int**| Rows per page | [optional] [default to 25] |
| **after** | **string**| Cursor from paging.after of the previous page. | [optional] |

### Return type

[**\Zernio\Model\ListAdVideos200Response**](../Model/ListAdVideos200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listAdsTikTokIdentities()`

```php
listAdsTikTokIdentities($account_id, $ad_account_id): \Zernio\Model\ListAdsTikTokIdentities200Response
```

List TikTok ad identities

Lists the identities an ad on this TikTok advertiser may run as (the profile shown on the ad):  - the advertiser's own TikTok accounts (TT_USER) - Business Center authorized accounts (BC_AUTH_TT) - custom brand identities (CUSTOMIZED_USER)  Pass the chosen `identityId` on POST /v1/ads/create or POST /v1/ads/boost. Spark-post identities (AUTH_CODE) are not listed; a Spark code creates its own.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCreativesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | A tiktok or tiktokads account ID
$ad_account_id = 'ad_account_id_example'; // string | TikTok advertiser ID

try {
    $result = $apiInstance->listAdsTikTokIdentities($account_id, $ad_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCreativesApi->listAdsTikTokIdentities: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| A tiktok or tiktokads account ID | |
| **ad_account_id** | **string**| TikTok advertiser ID | |

### Return type

[**\Zernio\Model\ListAdsTikTokIdentities200Response**](../Model/ListAdsTikTokIdentities200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listPartnershipAdContent()`

```php
listPartnershipAdContent($account_id, $creator_username, $post_url, $only_allowlisted): \Zernio\Model\ListPartnershipAdContent200Response
```

List partnership ad content

Lists a creator's Instagram posts you can run as Partnership Ads, looked up by creator or post link (private beta).  Lists creator Instagram posts available to the advertiser for Partnership Ads. Supply creatorUsername or postUrl. Requires instagram_branded_content_ads_brand permission and an advertiser Instagram Business Account whose Facebook Page belongs to a Meta business portfolio. Returns up to 50 posts.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCreativesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio SocialAccount ID.
$creator_username = 'creator_username_example'; // string | Creator username. Required unless postUrl is supplied.
$post_url = 'post_url_example'; // string | Instagram post permalink. Required unless creatorUsername is supplied.
$only_allowlisted = True; // bool | With creatorUsername, return only posts that are ready to run as ads. Ignored with postUrl.

try {
    $result = $apiInstance->listPartnershipAdContent($account_id, $creator_username, $post_url, $only_allowlisted);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCreativesApi->listPartnershipAdContent: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio SocialAccount ID. | |
| **creator_username** | **string**| Creator username. Required unless postUrl is supplied. | [optional] |
| **post_url** | **string**| Instagram post permalink. Required unless creatorUsername is supplied. | [optional] |
| **only_allowlisted** | **bool**| With creatorUsername, return only posts that are ready to run as ads. Ignored with postUrl. | [optional] |

### Return type

[**\Zernio\Model\ListPartnershipAdContent200Response**](../Model/ListPartnershipAdContent200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listPartnershipAdPermissions()`

```php
listPartnershipAdPermissions($account_id, $creator_username): \Zernio\Model\ListPartnershipAdPermissions200Response
```

List partnership permissions

Lists the creators who have granted, or have pending, permission for your Instagram account to run Partnership Ads with them (private beta).  Lists granted or pending creator permissions for the advertiser Instagram Business Account. Requires instagram_branded_content_ads_brand permission.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCreativesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio SocialAccount ID.
$creator_username = 'creator_username_example'; // string | Filter by creator username.

try {
    $result = $apiInstance->listPartnershipAdPermissions($account_id, $creator_username);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCreativesApi->listPartnershipAdPermissions: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio SocialAccount ID. | |
| **creator_username** | **string**| Filter by creator username. | [optional] |

### Return type

[**\Zernio\Model\ListPartnershipAdPermissions200Response**](../Model/ListPartnershipAdPermissions200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listPartnershipBoostAccess()`

```php
listPartnershipBoostAccess($account_id, $media_id): \Zernio\Model\ListPartnershipBoostAccess200Response
```

List brands allowed to boost a post

Lists the brands a creator allows to boost one of their branded content posts (private beta).  Brands come back as Instagram account IDs. Applies to posts that carry the paid partnership label. Requires instagram_branded_content_creator permission.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCreativesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio SocialAccount ID.
$media_id = 'media_id_example'; // string | Instagram media ID of one of the creator account posts.

try {
    $result = $apiInstance->listPartnershipBoostAccess($account_id, $media_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCreativesApi->listPartnershipBoostAccess: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio SocialAccount ID. | |
| **media_id** | **string**| Instagram media ID of one of the creator account posts. | |

### Return type

[**\Zernio\Model\ListPartnershipBoostAccess200Response**](../Model/ListPartnershipBoostAccess200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listPartnershipCreatorPosts()`

```php
listPartnershipCreatorPosts($account_id): \Zernio\Model\ListPartnershipCreatorPosts200Response
```

List creator posts

Lists the latest posts of a creator's own Instagram account, to pick the one a brand may run as a Partnership Ad (private beta).  Returns up to 25 posts, newest first. Use a post id with the ad code and boost access endpoints. Requires instagram_branded_content_creator permission.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCreativesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio SocialAccount ID.

try {
    $result = $apiInstance->listPartnershipCreatorPosts($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCreativesApi->listPartnershipCreatorPosts: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio SocialAccount ID. | |

### Return type

[**\Zernio\Model\ListPartnershipCreatorPosts200Response**](../Model/ListPartnershipCreatorPosts200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `removePartnershipApprovedCreator()`

```php
removePartnershipApprovedCreator($account_id, $creator_username): \Zernio\Model\ApprovePartnershipCreator201Response
```

Remove an approved creator

Removes a creator from your Instagram account's approved creators list (private beta).  Requires instagram_branded_content_brand permission.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCreativesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio SocialAccount ID.
$creator_username = 'creator_username_example'; // string | Username of the creator to remove.

try {
    $result = $apiInstance->removePartnershipApprovedCreator($account_id, $creator_username);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCreativesApi->removePartnershipApprovedCreator: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio SocialAccount ID. | |
| **creator_username** | **string**| Username of the creator to remove. | |

### Return type

[**\Zernio\Model\ApprovePartnershipCreator201Response**](../Model/ApprovePartnershipCreator201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `setPartnershipAdPermission()`

```php
setPartnershipAdPermission($set_partnership_ad_permission_request): \Zernio\Model\SetPartnershipAdPermission200Response
```

Set partnership permission

Asks a creator for permission to run Partnership Ads with their content, or revokes it (private beta).  Requests permission from a creator or revokes it when revoke is true. Requests require the creator to approve in Instagram. Requires instagram_branded_content_ads_brand permission.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCreativesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$set_partnership_ad_permission_request = {"accountId":"507f1f77bcf86cd799439011","creatorUsername":"example_creator","revoke":false}; // \Zernio\Model\SetPartnershipAdPermissionRequest

try {
    $result = $apiInstance->setPartnershipAdPermission($set_partnership_ad_permission_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCreativesApi->setPartnershipAdPermission: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **set_partnership_ad_permission_request** | [**\Zernio\Model\SetPartnershipAdPermissionRequest**](../Model/SetPartnershipAdPermissionRequest.md)|  | |

### Return type

[**\Zernio\Model\SetPartnershipAdPermission200Response**](../Model/SetPartnershipAdPermission200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `setPartnershipBoostAccess()`

```php
setPartnershipBoostAccess($set_partnership_boost_access_request): \Zernio\Model\SetPartnershipBoostAccess200Response
```

Allow or stop a brand boosting a post

Lets a creator allow a brand to boost one of their branded content posts, or withdraw that (private beta).  Applies to posts that carry the paid partnership label. Requires instagram_branded_content_creator permission.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCreativesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$set_partnership_boost_access_request = {"accountId":"507f1f77bcf86cd799439011","mediaId":"17900000000000000","brandUsername":"example_brand","allowed":true}; // \Zernio\Model\SetPartnershipBoostAccessRequest

try {
    $result = $apiInstance->setPartnershipBoostAccess($set_partnership_boost_access_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCreativesApi->setPartnershipBoostAccess: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **set_partnership_boost_access_request** | [**\Zernio\Model\SetPartnershipBoostAccessRequest**](../Model/SetPartnershipBoostAccessRequest.md)|  | |

### Return type

[**\Zernio\Model\SetPartnershipBoostAccess200Response**](../Model/SetPartnershipBoostAccess200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateAdCreative()`

```php
updateAdCreative($creative_id, $update_ad_creative_request): \Zernio\Model\UpdateAdCreative200Response
```

Rename a creative

Renames a Meta creative (Meta does not allow other changes, so make a new creative to change its content).  Creatives are immutable on Meta beyond `name`. For content changes create a new creative (POST /v1/ads/creatives) and swap it onto the ad (PUT /v1/ads/{adId} with `creative`).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCreativesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$creative_id = 'creative_id_example'; // string | Platform creative id
$update_ad_creative_request = new \Zernio\Model\UpdateAdCreativeRequest(); // \Zernio\Model\UpdateAdCreativeRequest

try {
    $result = $apiInstance->updateAdCreative($creative_id, $update_ad_creative_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCreativesApi->updateAdCreative: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **creative_id** | **string**| Platform creative id | |
| **update_ad_creative_request** | [**\Zernio\Model\UpdateAdCreativeRequest**](../Model/UpdateAdCreativeRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateAdCreative200Response**](../Model/UpdateAdCreative200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `uploadAdImage()`

```php
uploadAdImage($upload_ad_image_request): \Zernio\Model\UploadAdImage201Response
```

Upload an ad image from base64

Uploads an image file to a Meta ad account's library, for creatives that are not hosted at a public URL.  Returns the image `hash` (Meta's identifier for the asset) and the Meta-hosted `url`, which can be used directly as `imageUrl` on the create endpoints. Max 30 MB decoded.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCreativesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$upload_ad_image_request = new \Zernio\Model\UploadAdImageRequest(); // \Zernio\Model\UploadAdImageRequest

try {
    $result = $apiInstance->uploadAdImage($upload_ad_image_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCreativesApi->uploadAdImage: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **upload_ad_image_request** | [**\Zernio\Model\UploadAdImageRequest**](../Model/UploadAdImageRequest.md)|  | |

### Return type

[**\Zernio\Model\UploadAdImage201Response**](../Model/UploadAdImage201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `uploadAdVideo()`

```php
uploadAdVideo($upload_ad_video_request): \Zernio\Model\UploadAdVideo201Response
```

Upload an ad video

Uploads a video to a Meta ad account from a URL or file, so you can preview it or use it in ads before any ad exists.  This is a standalone ad-video upload (parallel to POST /v1/ads/images). A video creative can then be rendered via POST /v1/ads/preview or attached via `video.id` on POST /v1/ads/create before an ad exists.  ### Input  Exactly one is required:  - `videoUrl`: an https URL we download server-side (SSRF-guarded). - `videoBase64`: raw bytes. Capped by Vercel's body limit, around 4.5 MB payload in practice, so larger videos must come via `videoUrl`.  ### Response  Returns the Meta `video.id` (reusable wherever `video.id` is accepted) plus Meta's auto-generated poster URL when available.  By default the endpoint waits until Meta reports the video ready and answers 201. Chunked upload + transcode can take minutes; the handler runs up to 800 s.  A `videoUrl` file over 500 MB always answers 202 with `video.status: processing` as soon as Meta opens the upload session. The bytes are sent after the response, as in async mode, and the `ad.video.processed` webhook fires when it ends.  Sending a large file can take far longer than 800 s: Zernio sends it in background steps that resume where the previous one stopped, up to about 100 minutes. The host serving `videoUrl` must keep the file unchanged until then.  Sending the same `videoUrl` to the same ad account again from the same user while it uploads, or within 30 minutes after, answers 202 with the same video id instead of uploading a second copy.  A re-send in the few seconds while the first one opens its upload session answers 409: retry it.  When the transfer leaves too little of that time for Meta to finish processing, the endpoint answers 202 with `video.status: processing` and the video id instead of timing out. Then poll `GET /v1/ads/videos/{videoId}` until `status` is `ready`. No `ad.video.processed` webhook fires for that case.  ### Async mode  Send `async: true` to get a 202 with `video.status: processing`: for `videoUrl` as soon as Meta opens the upload session, before the bytes are sent; for `videoBase64` once Meta has the bytes. Then either:  - poll `GET /v1/ads/videos/{videoId}` until `status` is `ready`, or - subscribe to the `ad.video.processed` webhook. It also fires with `video.status: error` when sending the bytes fails; Zernio then deletes the partial video.  A create call that references the video while it is still processing waits up to 30 s, then answers 409 `invalid_resource_state` naming the status endpoint.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCreativesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$upload_ad_video_request = new \Zernio\Model\UploadAdVideoRequest(); // \Zernio\Model\UploadAdVideoRequest

try {
    $result = $apiInstance->uploadAdVideo($upload_ad_video_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCreativesApi->uploadAdVideo: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **upload_ad_video_request** | [**\Zernio\Model\UploadAdVideoRequest**](../Model/UploadAdVideoRequest.md)|  | |

### Return type

[**\Zernio\Model\UploadAdVideo201Response**](../Model/UploadAdVideo201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
