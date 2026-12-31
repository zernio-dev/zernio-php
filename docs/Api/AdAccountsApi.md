# Zernio\AdAccountsApi



All URIs are relative to https://zernio.com/api, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**addAccountCallAssets()**](AdAccountsApi.md#addAccountCallAssets) | **POST** /v1/ads/accounts/call-assets | Add account call assets |
| [**addAccountCallouts()**](AdAccountsApi.md#addAccountCallouts) | **POST** /v1/ads/accounts/callouts | Add account callouts |
| [**addAccountSitelinks()**](AdAccountsApi.md#addAccountSitelinks) | **POST** /v1/ads/accounts/sitelinks | Add account sitelinks |
| [**addAccountStructuredSnippets()**](AdAccountsApi.md#addAccountStructuredSnippets) | **POST** /v1/ads/accounts/structured-snippets | Add account snippets |
| [**answerManagedAdsInfoRequest()**](AdAccountsApi.md#answerManagedAdsInfoRequest) | **POST** /v1/ads/managed/enrollment/info-answer | Answer the review&#39;s request for a detail |
| [**askManagedAdsOwner()**](AdAccountsApi.md#askManagedAdsOwner) | **POST** /v1/ads/managed/enrollment/ask-owner | Ask an owner to finish the application |
| [**assignAdAccountUser()**](AdAccountsApi.md#assignAdAccountUser) | **POST** /v1/ads/accounts/users | Assign a user to an ad account |
| [**assignPageUser()**](AdAccountsApi.md#assignPageUser) | **POST** /v1/ads/page-users | Assign a user to a Page |
| [**attachAdLabel()**](AdAccountsApi.md#attachAdLabel) | **POST** /v1/ads/labels/{labelId}/assignments | Attach a Google Ads label |
| [**changeManagedAdsContactEmail()**](AdAccountsApi.md#changeManagedAdsContactEmail) | **POST** /v1/ads/managed/enrollment/contact-email | Deprecated; update a pending application&#39;s contact email without sending a code |
| [**checkManagedAdAccountPage()**](AdAccountsApi.md#checkManagedAdAccountPage) | **POST** /v1/connect/{platform}/zernio-managed/{managedAdAccountId}/page/check | Re-check the Page step now |
| [**checkManagedMerchantCenter()**](AdAccountsApi.md#checkManagedMerchantCenter) | **POST** /v1/connect/{platform}/zernio-managed/{managedAdAccountId}/merchant-center/check | Check the Merchant Center website now |
| [**closeManagedAdAccount()**](AdAccountsApi.md#closeManagedAdAccount) | **POST** /v1/ads/accounts/{accountId}/close | Close an ad account by Zernio |
| [**connectManagedAdAccountConversions()**](AdAccountsApi.md#connectManagedAdAccountConversions) | **POST** /v1/connect/{platform}/zernio-managed/{managedAdAccountId}/conversions | Connect conversion tracking to an ad account by Zernio |
| [**connectManagedAdAccountPage()**](AdAccountsApi.md#connectManagedAdAccountPage) | **POST** /v1/connect/{platform}/zernio-managed/{managedAdAccountId}/page | Connect a Page to a Meta ad account by Zernio |
| [**createAdAccount()**](AdAccountsApi.md#createAdAccount) | **POST** /v1/ads/accounts | Create ad account |
| [**createAdLabel()**](AdAccountsApi.md#createAdLabel) | **POST** /v1/ads/labels | Create a Google Ads label |
| [**createAdNegativeKeywordList()**](AdAccountsApi.md#createAdNegativeKeywordList) | **POST** /v1/ads/accounts/negative-keyword-lists | Create a negative keyword list |
| [**createCustomConversion()**](AdAccountsApi.md#createCustomConversion) | **POST** /v1/accounts/{accountId}/custom-conversions | Create custom conversion |
| [**createHighDemandPeriod()**](AdAccountsApi.md#createHighDemandPeriod) | **POST** /v1/ads/high-demand-periods | Schedule a budget increase |
| [**createManagedAdAccountPagePortfolio()**](AdAccountsApi.md#createManagedAdAccountPagePortfolio) | **POST** /v1/connect/{platform}/zernio-managed/{managedAdAccountId}/page/portfolio | Create a business portfolio for the Page |
| [**createManagedAdsDocumentUpload()**](AdAccountsApi.md#createManagedAdsDocumentUpload) | **POST** /v1/ads/managed/enrollment/document | Get an upload link for a verification document |
| [**createManagedAdsEnrollment()**](AdAccountsApi.md#createManagedAdsEnrollment) | **POST** /v1/ads/managed/enrollment | Apply for ad accounts by Zernio |
| [**createValueRuleSet()**](AdAccountsApi.md#createValueRuleSet) | **POST** /v1/ads/value-rule-sets | Create a value rule set |
| [**createZernioManagedAdAccount()**](AdAccountsApi.md#createZernioManagedAdAccount) | **POST** /v1/connect/{platform}/zernio-managed | Open an ad account by Zernio |
| [**deleteAdComment()**](AdAccountsApi.md#deleteAdComment) | **DELETE** /v1/ads/{adId}/comments/{commentId} | Delete an ad comment |
| [**deleteAdNegativeKeywordList()**](AdAccountsApi.md#deleteAdNegativeKeywordList) | **DELETE** /v1/ads/accounts/negative-keyword-lists/{listId} | Delete a negative keyword list |
| [**deleteValueRuleSet()**](AdAccountsApi.md#deleteValueRuleSet) | **DELETE** /v1/ads/value-rule-sets/{valueRuleSetId} | Delete a value rule set |
| [**detachAdLabel()**](AdAccountsApi.md#detachAdLabel) | **DELETE** /v1/ads/labels/{labelId}/assignments | Detach a Google Ads label |
| [**disputeManagedAdReview()**](AdAccountsApi.md#disputeManagedAdReview) | **POST** /v1/ads/managed/reviews/{adId}/dispute | Ask a person to review an ad |
| [**editAdNegativeKeywordListKeywords()**](AdAccountsApi.md#editAdNegativeKeywordListKeywords) | **PATCH** /v1/ads/accounts/negative-keyword-lists/{listId}/keywords | Add or remove negative list keywords |
| [**getAdAccountBilling()**](AdAccountsApi.md#getAdAccountBilling) | **GET** /v1/ads/accounts/billing | Get ad account billing |
| [**getAdAccountFinance()**](AdAccountsApi.md#getAdAccountFinance) | **GET** /v1/ads/accounts/finance | Ad account finances |
| [**getAdAccountHealth()**](AdAccountsApi.md#getAdAccountHealth) | **GET** /v1/ads/accounts/health | Check an ad account before creating ads |
| [**getAdAccountHierarchy()**](AdAccountsApi.md#getAdAccountHierarchy) | **GET** /v1/ads/accounts/hierarchy | Get manager account hierarchy |
| [**getAdAccountLiveEntities()**](AdAccountsApi.md#getAdAccountLiveEntities) | **GET** /v1/ads/accounts/live | Read an ad account&#39;s campaigns and ad sets live |
| [**getAdBudget()**](AdAccountsApi.md#getAdBudget) | **GET** /v1/ads/budget | Get the ad budget of ad accounts by Zernio |
| [**getAdComments()**](AdAccountsApi.md#getAdComments) | **GET** /v1/ads/{adId}/comments | List comments on an ad |
| [**getAdNegativeKeywordList()**](AdAccountsApi.md#getAdNegativeKeywordList) | **GET** /v1/ads/accounts/negative-keyword-lists/{listId} | Get a negative keyword list |
| [**getAdSpendStatement()**](AdAccountsApi.md#getAdSpendStatement) | **GET** /v1/ads/spend-statement | Get the ad spend statement |
| [**getAdsActivityLog()**](AdAccountsApi.md#getAdsActivityLog) | **GET** /v1/ads/activity | Ad account change / audit log |
| [**getDsaDefaults()**](AdAccountsApi.md#getDsaDefaults) | **GET** /v1/ads/dsa-defaults | Get ad account DSA defaults |
| [**getDsaRecommendations()**](AdAccountsApi.md#getDsaRecommendations) | **GET** /v1/ads/dsa-recommendations | Get DSA recommendations |
| [**getIosFourteenCampaignLimits()**](AdAccountsApi.md#getIosFourteenCampaignLimits) | **GET** /v1/ads/ios-fourteen-campaign-limits | Get iOS 14 campaign limits |
| [**getManagedAdAccountPage()**](AdAccountsApi.md#getManagedAdAccountPage) | **GET** /v1/connect/{platform}/zernio-managed/{managedAdAccountId}/page | Get the Page step of a Meta ad account by Zernio |
| [**getManagedAdsCapabilities()**](AdAccountsApi.md#getManagedAdsCapabilities) | **GET** /v1/ads/managed/capabilities | What ad accounts by Zernio cannot run |
| [**getManagedAdsEnrollment()**](AdAccountsApi.md#getManagedAdsEnrollment) | **GET** /v1/ads/managed/enrollment | Get the application for ad accounts by Zernio |
| [**getManagedAppAuthorization()**](AdAccountsApi.md#getManagedAppAuthorization) | **GET** /v1/ads/managed/app-authorization | Check a Meta app&#39;s authorization of an ad account by Zernio |
| [**getManagedMerchantCenter()**](AdAccountsApi.md#getManagedMerchantCenter) | **GET** /v1/connect/{platform}/zernio-managed/{managedAdAccountId}/merchant-center | Get the Merchant Center of a Google ad account by Zernio |
| [**getValueRuleSet()**](AdAccountsApi.md#getValueRuleSet) | **GET** /v1/ads/value-rule-sets/{valueRuleSetId} | Read a value rule set |
| [**hideAdComment()**](AdAccountsApi.md#hideAdComment) | **POST** /v1/ads/{adId}/comments/{commentId}/hide | Hide or unhide an ad comment |
| [**inviteAdAccountToManager()**](AdAccountsApi.md#inviteAdAccountToManager) | **POST** /v1/ads/accounts/manager-links | Invite a client account to a manager |
| [**inviteAdAccountUser()**](AdAccountsApi.md#inviteAdAccountUser) | **POST** /v1/ads/accounts/user-invitations | Invite a user to an ad account by email |
| [**keepManagedAdAccount()**](AdAccountsApi.md#keepManagedAdAccount) | **POST** /v1/ads/accounts/{accountId}/keep | Keep an unused ad account by Zernio |
| [**listAccountCallAssets()**](AdAccountsApi.md#listAccountCallAssets) | **GET** /v1/ads/accounts/call-assets | List account call assets |
| [**listAccountCallouts()**](AdAccountsApi.md#listAccountCallouts) | **GET** /v1/ads/accounts/callouts | List account callouts |
| [**listAccountSitelinks()**](AdAccountsApi.md#listAccountSitelinks) | **GET** /v1/ads/accounts/sitelinks | List account sitelinks |
| [**listAccountStructuredSnippets()**](AdAccountsApi.md#listAccountStructuredSnippets) | **GET** /v1/ads/accounts/structured-snippets | List account snippets |
| [**listAdAccountUserInvitationApprovals()**](AdAccountsApi.md#listAdAccountUserInvitationApprovals) | **GET** /v1/ads/accounts/user-invitations/pending-approvals | List invitations awaiting multi-party approval |
| [**listAdAccountUserInvitations()**](AdAccountsApi.md#listAdAccountUserInvitations) | **GET** /v1/ads/accounts/user-invitations | List user access invitations |
| [**listAdAccountUsers()**](AdAccountsApi.md#listAdAccountUsers) | **GET** /v1/ads/accounts/users | Ad account users |
| [**listAdAccounts()**](AdAccountsApi.md#listAdAccounts) | **GET** /v1/ads/accounts | List ad accounts |
| [**listAdLabels()**](AdAccountsApi.md#listAdLabels) | **GET** /v1/ads/labels | List ad labels |
| [**listAdNegativeKeywordLists()**](AdAccountsApi.md#listAdNegativeKeywordLists) | **GET** /v1/ads/accounts/negative-keyword-lists | List negative keyword lists |
| [**listAdStudies()**](AdAccountsApi.md#listAdStudies) | **GET** /v1/ads/studies | A/B tests and lift studies |
| [**listAdsBusinessCenters()**](AdAccountsApi.md#listAdsBusinessCenters) | **GET** /v1/ads/business-centers | List TikTok Business Centers |
| [**listAdsInstagramAccounts()**](AdAccountsApi.md#listAdsInstagramAccounts) | **GET** /v1/ads/instagram-accounts | List Instagram ad identities |
| [**listAdsInstagramPosts()**](AdAccountsApi.md#listAdsInstagramPosts) | **GET** /v1/ads/instagram-posts | List Instagram posts to boost |
| [**listAdvertisableApplications()**](AdAccountsApi.md#listAdvertisableApplications) | **GET** /v1/ads/advertisable-applications | List advertisable apps |
| [**listCustomConversions()**](AdAccountsApi.md#listCustomConversions) | **GET** /v1/accounts/{accountId}/custom-conversions | List custom conversions |
| [**listHighDemandPeriods()**](AdAccountsApi.md#listHighDemandPeriods) | **GET** /v1/ads/high-demand-periods | List high-demand periods |
| [**listManagedAdReviews()**](AdAccountsApi.md#listManagedAdReviews) | **GET** /v1/ads/managed/reviews | List the Zernio check of ads |
| [**listMetaBusinessUsers()**](AdAccountsApi.md#listMetaBusinessUsers) | **GET** /v1/ads/businesses/users | Business users |
| [**listMetaBusinesses()**](AdAccountsApi.md#listMetaBusinesses) | **GET** /v1/ads/businesses | Businesses list |
| [**listPageUsers()**](AdAccountsApi.md#listPageUsers) | **GET** /v1/ads/page-users | Page users of a business |
| [**listTikTokAdPixels()**](AdAccountsApi.md#listTikTokAdPixels) | **GET** /v1/ads/pixels | List TikTok ad pixels |
| [**listValueRuleSets()**](AdAccountsApi.md#listValueRuleSets) | **GET** /v1/ads/value-rule-sets | List value rule sets |
| [**pauseManagedAdAccount()**](AdAccountsApi.md#pauseManagedAdAccount) | **POST** /v1/ads/accounts/{accountId}/pause | Pause an ad account by Zernio |
| [**prefillManagedAdsEnrollment()**](AdAccountsApi.md#prefillManagedAdsEnrollment) | **POST** /v1/ads/managed/enrollment/prefill | Look up the business in a public registry |
| [**recheckManagedAdReview()**](AdAccountsApi.md#recheckManagedAdReview) | **POST** /v1/ads/managed/reviews/{adId}/recheck | Ask for a recheck of a paused ad |
| [**removeAccountCallAsset()**](AdAccountsApi.md#removeAccountCallAsset) | **DELETE** /v1/ads/accounts/call-assets | Remove account call asset |
| [**removeAccountCallout()**](AdAccountsApi.md#removeAccountCallout) | **DELETE** /v1/ads/accounts/callouts | Remove account callout |
| [**removeAccountSitelink()**](AdAccountsApi.md#removeAccountSitelink) | **DELETE** /v1/ads/accounts/sitelinks | Remove account sitelink |
| [**removeAccountStructuredSnippet()**](AdAccountsApi.md#removeAccountStructuredSnippet) | **DELETE** /v1/ads/accounts/structured-snippets | Remove account snippet |
| [**removeAdAccountUser()**](AdAccountsApi.md#removeAdAccountUser) | **DELETE** /v1/ads/accounts/users | Remove a user from an ad account |
| [**removeAdLabel()**](AdAccountsApi.md#removeAdLabel) | **DELETE** /v1/ads/labels/{labelId} | Remove a Google Ads label |
| [**removePageUser()**](AdAccountsApi.md#removePageUser) | **DELETE** /v1/ads/page-users | Remove a user from a Page |
| [**replaceAdNegativeKeywordListKeywords()**](AdAccountsApi.md#replaceAdNegativeKeywordListKeywords) | **PUT** /v1/ads/accounts/negative-keyword-lists/{listId}/keywords | Replace negative list keywords |
| [**replyToAdComment()**](AdAccountsApi.md#replyToAdComment) | **POST** /v1/ads/{adId}/comments/{commentId}/reply | Reply to an ad comment |
| [**resendManagedAdsVerification()**](AdAccountsApi.md#resendManagedAdsVerification) | **POST** /v1/ads/managed/enrollment/resend-verification | Deprecated no-op; email verification codes are no longer sent |
| [**resumeManagedAdAccount()**](AdAccountsApi.md#resumeManagedAdAccount) | **POST** /v1/ads/accounts/{accountId}/resume | Resume an ad account by Zernio |
| [**revokeAdAccountUserInvitation()**](AdAccountsApi.md#revokeAdAccountUserInvitation) | **DELETE** /v1/ads/accounts/user-invitations | Revoke a user access invitation |
| [**setManagedAdAccountMonthlyCap()**](AdAccountsApi.md#setManagedAdAccountMonthlyCap) | **PUT** /v1/ads/accounts/{accountId}/monthly-cap | Set the monthly cap of an ad account by Zernio |
| [**setUpAdAccountBilling()**](AdAccountsApi.md#setUpAdAccountBilling) | **POST** /v1/ads/accounts/billing | Set up ad account billing (monthly invoicing) |
| [**startManagedMerchantCenter()**](AdAccountsApi.md#startManagedMerchantCenter) | **POST** /v1/connect/{platform}/zernio-managed/{managedAdAccountId}/merchant-center | Set up Merchant Center for a Google ad account by Zernio |
| [**stopManagedAdAccountSpend()**](AdAccountsApi.md#stopManagedAdAccountSpend) | **POST** /v1/ads/accounts/{accountId}/stop-spend | Stop all ad spend on an ad account by Zernio |
| [**updateAccountCallAssets()**](AdAccountsApi.md#updateAccountCallAssets) | **PUT** /v1/ads/accounts/call-assets | Update account call assets |
| [**updateAccountCallouts()**](AdAccountsApi.md#updateAccountCallouts) | **PUT** /v1/ads/accounts/callouts | Update account callouts |
| [**updateAccountSitelinks()**](AdAccountsApi.md#updateAccountSitelinks) | **PUT** /v1/ads/accounts/sitelinks | Update account sitelinks |
| [**updateAccountStructuredSnippets()**](AdAccountsApi.md#updateAccountStructuredSnippets) | **PUT** /v1/ads/accounts/structured-snippets | Update account snippets |
| [**updateAdAccount()**](AdAccountsApi.md#updateAdAccount) | **PATCH** /v1/ads/accounts | Update ad account settings |
| [**updateAdAccountManagerLink()**](AdAccountsApi.md#updateAdAccountManagerLink) | **PATCH** /v1/ads/accounts/manager-links | Accept, decline, cancel or end a manager link |
| [**updateAdLabel()**](AdAccountsApi.md#updateAdLabel) | **PATCH** /v1/ads/labels/{labelId} | Update a Google Ads label |
| [**updateAdNegativeKeywordList()**](AdAccountsApi.md#updateAdNegativeKeywordList) | **PUT** /v1/ads/accounts/negative-keyword-lists/{listId} | Rename a negative keyword list |
| [**updateManagedAdsEnrollment()**](AdAccountsApi.md#updateManagedAdsEnrollment) | **PATCH** /v1/ads/managed/enrollment | Add verification details to the application |
| [**updateValueRuleSet()**](AdAccountsApi.md#updateValueRuleSet) | **PUT** /v1/ads/value-rule-sets/{valueRuleSetId} | Replace a value rule set |
| [**verifyManagedAdsContactEmail()**](AdAccountsApi.md#verifyManagedAdsContactEmail) | **POST** /v1/ads/managed/enrollment/verify-email | Deprecated no-op; email verification codes are no longer required |
| [**withdrawAdAccountUserInvitationApproval()**](AdAccountsApi.md#withdrawAdAccountUserInvitationApproval) | **DELETE** /v1/ads/accounts/user-invitations/pending-approvals | Withdraw an invitation awaiting multi-party approval |


## `addAccountCallAssets()`

```php
addAccountCallAssets($add_account_call_assets_request): \Zernio\Model\AddAccountCallAssets201Response
```

Add account call assets

Creates call assets (phone numbers) and attaches them at account level in Google Ads so they can show on ads across all campaigns.  Creates assets and customer_asset links for this Google customer. Links apply at account level.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$add_account_call_assets_request = {"accountId":"64b1f0c8a1b2c3d4e5f60718","adAccountId":"1234567890","callAssets":[{"countryCode":"US","phoneNumber":"(555) 123-4567","conversionReportingState":"USE_RESOURCE_LEVEL_CALL_CONVERSION_ACTION","conversionAction":"customers/1234567890/conversionActions/987654","adSchedule":[{"dayOfWeek":"MONDAY","startHour":9,"endHour":17}]}]}; // \Zernio\Model\AddAccountCallAssetsRequest

try {
    $result = $apiInstance->addAccountCallAssets($add_account_call_assets_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->addAccountCallAssets: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **add_account_call_assets_request** | [**\Zernio\Model\AddAccountCallAssetsRequest**](../Model/AddAccountCallAssetsRequest.md)|  | |

### Return type

[**\Zernio\Model\AddAccountCallAssets201Response**](../Model/AddAccountCallAssets201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `addAccountCallouts()`

```php
addAccountCallouts($add_account_callouts_request): \Zernio\Model\AddAccountCallouts201Response
```

Add account callouts

Creates callouts and attaches them at account level in Google Ads so they can show on ads across all campaigns.  Creates assets and customer_asset links for this Google customer. Links apply at account level.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$add_account_callouts_request = {"accountId":"64b1f0c8a1b2c3d4e5f60718","adAccountId":"1234567890","callouts":["Fast setup"]}; // \Zernio\Model\AddAccountCalloutsRequest

try {
    $result = $apiInstance->addAccountCallouts($add_account_callouts_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->addAccountCallouts: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **add_account_callouts_request** | [**\Zernio\Model\AddAccountCalloutsRequest**](../Model/AddAccountCalloutsRequest.md)|  | |

### Return type

[**\Zernio\Model\AddAccountCallouts201Response**](../Model/AddAccountCallouts201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `addAccountSitelinks()`

```php
addAccountSitelinks($add_account_sitelinks_request): \Zernio\Model\AddAccountSitelinks201Response
```

Add account sitelinks

Creates sitelinks and attaches them at account level in Google Ads so they can show on ads across all campaigns.  Creates assets and customer_asset links for this Google customer. Links apply at account level.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$add_account_sitelinks_request = {"accountId":"64b1f0c8a1b2c3d4e5f60718","adAccountId":"1234567890","sitelinks":[{"text":"Pricing","linkUrl":"https://zernio.com/pricing"}]}; // \Zernio\Model\AddAccountSitelinksRequest

try {
    $result = $apiInstance->addAccountSitelinks($add_account_sitelinks_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->addAccountSitelinks: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **add_account_sitelinks_request** | [**\Zernio\Model\AddAccountSitelinksRequest**](../Model/AddAccountSitelinksRequest.md)|  | |

### Return type

[**\Zernio\Model\AddAccountSitelinks201Response**](../Model/AddAccountSitelinks201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `addAccountStructuredSnippets()`

```php
addAccountStructuredSnippets($add_account_structured_snippets_request): \Zernio\Model\AddAccountStructuredSnippets201Response
```

Add account snippets

Creates structured snippets and attaches them at account level in Google Ads so they can show on ads across all campaigns.  Creates assets and customer_asset links for this Google customer. Links apply at account level.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$add_account_structured_snippets_request = {"accountId":"64b1f0c8a1b2c3d4e5f60718","adAccountId":"1234567890","structuredSnippets":[{"header":"Types","values":["Scheduling","Analytics","Messaging"]}]}; // \Zernio\Model\AddAccountStructuredSnippetsRequest

try {
    $result = $apiInstance->addAccountStructuredSnippets($add_account_structured_snippets_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->addAccountStructuredSnippets: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **add_account_structured_snippets_request** | [**\Zernio\Model\AddAccountStructuredSnippetsRequest**](../Model/AddAccountStructuredSnippetsRequest.md)|  | |

### Return type

[**\Zernio\Model\AddAccountStructuredSnippets201Response**](../Model/AddAccountStructuredSnippets201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `answerManagedAdsInfoRequest()`

```php
answerManagedAdsInfoRequest($answer_managed_ads_info_request_request): \Zernio\Model\UpdateManagedAdsEnrollment200Response
```

Answer the review's request for a detail

Answers the detail Zernio's review asked for on a pending application (`enrollment.infoRequest`). The answer goes to the person deciding the application; answering again replaces it.  ### Errors  - 409 `invalid_resource_state`: the application is not waiting for a detail from you, or `requestId` is not the question asked now.  Answers 404 unless ad accounts by Zernio are enabled for your workspace. Needs an owner or billing admin with access to every profile, through a full-access key or a signed-in session.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$answer_managed_ads_info_request_request = new \Zernio\Model\AnswerManagedAdsInfoRequestRequest(); // \Zernio\Model\AnswerManagedAdsInfoRequestRequest

try {
    $result = $apiInstance->answerManagedAdsInfoRequest($answer_managed_ads_info_request_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->answerManagedAdsInfoRequest: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **answer_managed_ads_info_request_request** | [**\Zernio\Model\AnswerManagedAdsInfoRequestRequest**](../Model/AnswerManagedAdsInfoRequestRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateManagedAdsEnrollment200Response**](../Model/UpdateManagedAdsEnrollment200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `askManagedAdsOwner()`

```php
askManagedAdsOwner(): \Zernio\Model\AskManagedAdsOwner200Response
```

Ask an owner to finish the application

Emails the workspace's owner and billing admins a link to finish the application for ad accounts by Zernio, which needs someone who manages billing. Any member may ask (not with a profile-scoped key). `asked` is the number of emails sent; a person asked in the last day is skipped.  ### Errors  - 409 `invalid_resource_state`: the application is already submitted or approved, or nobody else could be asked (you manage billing, so finish it yourself). - 429 `rate_limited`: once an hour per workspace.  Answers 404 unless ad accounts by Zernio are enabled for your workspace.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->askManagedAdsOwner();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->askManagedAdsOwner: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Zernio\Model\AskManagedAdsOwner200Response**](../Model/AskManagedAdsOwner200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `assignAdAccountUser()`

```php
assignAdAccountUser($assign_ad_account_user_request): \Zernio\Model\AssignAdAccountUser201Response
```

Assign a user to an ad account

Gives a person in your business portfolio access to a Meta ad account, as admin, advertiser, analyst or draft editor.  `MANAGE` is admin, `ADVERTISE` creates and edits ads, `ANALYZE` reads reports, `DRAFT` edits drafts only. Assigning an already assigned user replaces their task set.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$assign_ad_account_user_request = {"accountId":"64b1f0c8a1b2c3d4e5f60718","adAccountId":"act_123456789","userId":"1122334455","tasks":["ADVERTISE","ANALYZE"]}; // \Zernio\Model\AssignAdAccountUserRequest

try {
    $result = $apiInstance->assignAdAccountUser($assign_ad_account_user_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->assignAdAccountUser: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **assign_ad_account_user_request** | [**\Zernio\Model\AssignAdAccountUserRequest**](../Model/AssignAdAccountUserRequest.md)|  | |

### Return type

[**\Zernio\Model\AssignAdAccountUser201Response**](../Model/AssignAdAccountUser201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `assignPageUser()`

```php
assignPageUser($assign_page_user_request): \Zernio\Model\AssignPageUser201Response
```

Assign a user to a Page

Gives a person in your business portfolio tasks on a Facebook Page, such as advertising, so they can run ads for it.  The Page can be one the portfolio owns or was granted as a partner. Meta does not assign partner admins automatically, so after an owner shares a Page the partner calls this for the people whose tokens will advertise for it.  - `ADVERTISE` is what ad creation needs. - Assigning an already assigned user replaces their task set.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$assign_page_user_request = {"accountId":"64b1f0c8a1b2c3d4e5f60718","pageId":"123456789012345","businessId":"1234567890123","userId":"1122334455","tasks":["ADVERTISE","ANALYZE"]}; // \Zernio\Model\AssignPageUserRequest

try {
    $result = $apiInstance->assignPageUser($assign_page_user_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->assignPageUser: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **assign_page_user_request** | [**\Zernio\Model\AssignPageUserRequest**](../Model/AssignPageUserRequest.md)|  | |

### Return type

[**\Zernio\Model\AssignPageUser201Response**](../Model/AssignPageUser201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `attachAdLabel()`

```php
attachAdLabel($label_id, $google_ad_label_assignments): \Zernio\Model\AttachAdLabel200Response
```

Attach a Google Ads label

Attaches a Google Ads label to campaigns, ad groups, ads and keywords in one call, skipping any that already have it.  The label goes to campaigns, ad groups, ads and keywords (Google CampaignLabel, AdGroupLabel, AdGroupAdLabel and AdGroupCriterionLabel) in one mutate.  Idempotent: a target that already carries the label is counted in `unchanged` instead of failing the call.  ### Ids  All ids are Google's own. Ads and keywords use the composite id Google puts in their resource names:  - Ads: `{adGroupId}~{adId}` - Keywords: `{adGroupId}~{criterionId}` (the tail of `resourceName` on `GET /v1/ads/keywords`)

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$label_id = 'label_id_example'; // string | Google label id
$google_ad_label_assignments = new \Zernio\Model\GoogleAdLabelAssignments(); // \Zernio\Model\GoogleAdLabelAssignments

try {
    $result = $apiInstance->attachAdLabel($label_id, $google_ad_label_assignments);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->attachAdLabel: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **label_id** | **string**| Google label id | |
| **google_ad_label_assignments** | [**\Zernio\Model\GoogleAdLabelAssignments**](../Model/GoogleAdLabelAssignments.md)|  | |

### Return type

[**\Zernio\Model\AttachAdLabel200Response**](../Model/AttachAdLabel200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `changeManagedAdsContactEmail()`

```php
changeManagedAdsContactEmail($change_managed_ads_contact_email_request): \Zernio\Model\ChangeManagedAdsContactEmail200Response
```

Deprecated; update a pending application's contact email without sending a code

Deprecated. Updates the contact email on a pending application without sending any verification code or changing approval status.  ### Errors  - 400 `missing_required_field` on `enrollmentId` (`details.reason: enrollment_required`): several businesses qualify; send `enrollmentId`. `details.enrollments` lists them. - 409 `invalid_resource_state`: the application is no longer pending.  Answers 404 unless ad accounts by Zernio are enabled for your workspace. Needs an owner or billing admin with access to every profile, through a full-access key or a signed-in session.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$change_managed_ads_contact_email_request = new \Zernio\Model\ChangeManagedAdsContactEmailRequest(); // \Zernio\Model\ChangeManagedAdsContactEmailRequest

try {
    $result = $apiInstance->changeManagedAdsContactEmail($change_managed_ads_contact_email_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->changeManagedAdsContactEmail: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **change_managed_ads_contact_email_request** | [**\Zernio\Model\ChangeManagedAdsContactEmailRequest**](../Model/ChangeManagedAdsContactEmailRequest.md)|  | |

### Return type

[**\Zernio\Model\ChangeManagedAdsContactEmail200Response**](../Model/ChangeManagedAdsContactEmail200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `checkManagedAdAccountPage()`

```php
checkManagedAdAccountPage($platform, $managed_ad_account_id): \Zernio\Model\ConnectManagedAdAccountPage200Response
```

Re-check the Page step now

Runs a pending Page share again now, after a Facebook reconnect or an approval in Business Settings, instead of waiting for the 15-minute re-check.  - 429 `rate_limited`: Zernio checked this Page a moment ago. Try again in a minute.  Answers 404 unless ad accounts by Zernio are enabled for the account's workspace, and for an account you cannot reach. Needs an owner or billing admin of that workspace with access to every profile, through a full-access key or a signed-in session.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$platform = 'platform_example'; // string
$managed_ad_account_id = 'managed_ad_account_id_example'; // string | The ad account by Zernio's id.

try {
    $result = $apiInstance->checkManagedAdAccountPage($platform, $managed_ad_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->checkManagedAdAccountPage: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **platform** | **string**|  | |
| **managed_ad_account_id** | **string**| The ad account by Zernio&#39;s id. | |

### Return type

[**\Zernio\Model\ConnectManagedAdAccountPage200Response**](../Model/ConnectManagedAdAccountPage200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `checkManagedMerchantCenter()`

```php
checkManagedMerchantCenter($platform, $managed_ad_account_id): \Zernio\Model\StartManagedMerchantCenter200Response
```

Check the Merchant Center website now

Checks the website now, after you added the meta tag or the DNS record, and finishes the Merchant Center setup as far as it can: verify, claim, product source, link to the ad account. `lastError` says what stopped it.  - 404 `resource_not_found`: the Merchant Center was not started yet.  Answers 404 unless ad accounts by Zernio are enabled for the account's workspace, and for an account you cannot reach. Needs an owner or billing admin of that workspace with access to every profile, through a full-access key or a signed-in session.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$platform = 'platform_example'; // string
$managed_ad_account_id = 'managed_ad_account_id_example'; // string | The ad account by Zernio's id.

try {
    $result = $apiInstance->checkManagedMerchantCenter($platform, $managed_ad_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->checkManagedMerchantCenter: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **platform** | **string**|  | |
| **managed_ad_account_id** | **string**| The ad account by Zernio&#39;s id. | |

### Return type

[**\Zernio\Model\StartManagedMerchantCenter200Response**](../Model/StartManagedMerchantCenter200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `closeManagedAdAccount()`

```php
closeManagedAdAccount($account_id): \Zernio\Model\SetManagedAdAccountMonthlyCap200Response
```

Close an ad account by Zernio

Closes an ad account by Zernio and stops ads immediately. Late network spend is charged during about 72 hours of settling; then the account closes and leaves your profile. An account that never spent and never held a campaign closes right away. Works on running, paused or suspended accounts.  Unspent money stays in your balance. Repeating it answers the account as it stands; it cannot be undone.  ### Errors  - 400 `invalid_field_value` on `accountId`: not an ad account by Zernio. - 409 `invalid_resource_state`: the account is still being created. Close it once it is open.  Answers 404 unless ad accounts by Zernio are enabled for the account's workspace. Needs an owner or billing admin of that workspace with access to every profile, through a full-access key or a signed-in session.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ads account id of the ad account by Zernio.

try {
    $result = $apiInstance->closeManagedAdAccount($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->closeManagedAdAccount: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ads account id of the ad account by Zernio. | |

### Return type

[**\Zernio\Model\SetManagedAdAccountMonthlyCap200Response**](../Model/SetManagedAdAccountMonthlyCap200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectManagedAdAccountConversions()`

```php
connectManagedAdAccountConversions($platform, $managed_ad_account_id): \Zernio\Model\ConnectManagedAdAccountConversions200Response
```

Connect conversion tracking to an ad account by Zernio

Sends the profile's tracked sales and leads to this ad account by Zernio too, now, and answers where its conversions stand after. Zernio already tries this when the account opens; call it after adding the tracking tag, or to retry.  - `connected`: conversions reach the account. Already connected answers as it stands. - `needs_tag`: the profile tracks no site yet. Add the tracking tag, then call it again. - `not_connected`: `reason` says why.  ### Errors  - 409 `invalid_resource_state`: the account is not open yet. - On Google, when Google refuses every conversion action, the call fails with Google's error and nothing is connected.  Answers 404 unless ad accounts by Zernio are enabled for the account's workspace, and for an account you cannot reach. Needs an owner or billing admin of that workspace with access to every profile, through a full-access key or a signed-in session.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$platform = 'platform_example'; // string
$managed_ad_account_id = 'managed_ad_account_id_example'; // string | The ad account by Zernio's id.

try {
    $result = $apiInstance->connectManagedAdAccountConversions($platform, $managed_ad_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->connectManagedAdAccountConversions: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **platform** | **string**|  | |
| **managed_ad_account_id** | **string**| The ad account by Zernio&#39;s id. | |

### Return type

[**\Zernio\Model\ConnectManagedAdAccountConversions200Response**](../Model/ConnectManagedAdAccountConversions200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `connectManagedAdAccountPage()`

```php
connectManagedAdAccountPage($platform, $managed_ad_account_id, $connect_managed_ad_account_page_request): \Zernio\Model\ConnectManagedAdAccountPage200Response
```

Connect a Page to a Meta ad account by Zernio

Shares your Facebook Page with Zernio's business portfolio through your own Facebook connection, so the account's ads can run as it.  `approved` at once when Meta allows it; otherwise `pending` with the one step left in `nextAction`. Zernio re-checks a pending share every 15 minutes. `pageId` defaults to the profile's only connected Page.  ### Errors  - 400 `missing_required_field` on `pageId`: more than one Page is connected; name one. - 409 `invalid_resource_state`: the account is still opening or no longer delivers, it already runs ads as another Page or was opened for one (`endAdvertiserId`), or Zernio asked for another Page less than a day ago. - 422 `linked_account_required`: the Page is not connected (Facebook, or Instagram through Facebook Login) on the account's profile. `details.candidates` lists the Pages that are.  Answers 404 unless ad accounts by Zernio are enabled for the account's workspace, and for an account you cannot reach. Needs an owner or billing admin of that workspace with access to every profile, through a full-access key or a signed-in session.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$platform = 'platform_example'; // string
$managed_ad_account_id = 'managed_ad_account_id_example'; // string | The ad account by Zernio's id.
$connect_managed_ad_account_page_request = new \Zernio\Model\ConnectManagedAdAccountPageRequest(); // \Zernio\Model\ConnectManagedAdAccountPageRequest

try {
    $result = $apiInstance->connectManagedAdAccountPage($platform, $managed_ad_account_id, $connect_managed_ad_account_page_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->connectManagedAdAccountPage: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **platform** | **string**|  | |
| **managed_ad_account_id** | **string**| The ad account by Zernio&#39;s id. | |
| **connect_managed_ad_account_page_request** | [**\Zernio\Model\ConnectManagedAdAccountPageRequest**](../Model/ConnectManagedAdAccountPageRequest.md)|  | [optional] |

### Return type

[**\Zernio\Model\ConnectManagedAdAccountPage200Response**](../Model/ConnectManagedAdAccountPage200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createAdAccount()`

```php
createAdAccount($create_ad_account_request, $idempotency_key): \Zernio\Model\CreateAdAccount200Response
```

Create ad account

Creates a new Meta ad account in the user's own business portfolio, or a Google Ads client account under a manager (MCC) account the connection reaches. Billing must then be set up on the platform.  **Meta** (omit `platform` or send `meta`).  Creates a durable Meta ad account in the end user's own business portfolio using their connected Meta Ads token.  ### Meta requirements  - An active metaads accountId - Ads access - business_management permission - Business admin access  Discover portfolios with GET /v1/ads/businesses. System-user tokens may return an empty businesses list; supply the known business ID in that case.  ### Meta billing and limits  The self-serve account starts without a payment method. The user must add a payment method in Ads Manager before ads can deliver. Zernio cannot add payment methods.  Meta may require business verification and limits how many accounts a business can create. Closing an account does not guarantee more capacity. An ad account cannot truly be deleted, even after closing it and removing it from a business.  ### Meta fields  - timezoneId is Meta's numeric ID, not an IANA timezone name. Select it from https://developers.facebook.com/docs/marketing-api/reference/ad-account/timezone-ids/. For example, 1 is America/Los_Angeles. - Meta validates supported currencies and IDs. - endAdvertiser, mediaAgency and partner default to NONE for the self-serve flow.  ### Meta connection scope  The new account is added atomically to an existing scoped ad-account allowlist. Unrestricted connections stay unrestricted. Reconnecting the same Meta identity preserves this scope unless a caller explicitly replaces it.  Discovery is nudged immediately. Use the returned adAccountId with the existing ads endpoints.  ### Meta retries and failures  Zernio never retries creation. Send an Idempotency-Key to make a resend safe: the same key and body replay the original 201 without creating again. Without a key every request creates a new account. Unknown body fields are rejected. The Meta flow has no validateOnly or dry-run option.  - After a timeout or a 502 with details.creationStatus=unknown, check the business in Ads Manager before attempting another creation. An Idempotency-Key does not cover that 502. - A 201 with connectionUpdated=false means the account exists but needs reconnecting via GET /v1/connect/facebook/ads, with adAccountIds containing the returned ID and the previous scoped IDs. Do not repeat the create call.  **Google** (send `platform: google`).  Google only creates accounts through a manager account. The new client account is created under `managerCustomerId`, which must be a manager the Google user behind the googleads `accountId` reaches (directly or as a sub-manager). List them with GET /v1/ads/accounts/hierarchy.  Whose manager it is (the integrator's or the end user's) is the caller's choice: pass the connection that reaches it.  ### Google fields and limits  - `currency` (ISO 4217) and `timeZone` (IANA name, for example Europe/Madrid) cannot be changed after creation. - The account starts without billing: set it up in Google Ads before ads can serve. - Google caps how many accounts a manager can create and how many active client accounts it can hold.  ### Google result and retries  The new customer is added to the connection (and to a scoped connection's allowlist). Discovery is nudged immediately, and the returned adAccountId works with every other ads endpoint.  `validateOnly: true` asks Google to validate the request without creating anything and returns 200.  Zernio never retries creation. Send an Idempotency-Key to make a resend safe: the same key and body replay the original 201 without creating again. Without a key every request creates a new account.  - A validateOnly call and the real create need different keys. - After a 502 with details.creationStatus=unknown, check the manager in Google Ads before trying again: an Idempotency-Key does not cover that 502.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_ad_account_request = {"accountId":"69fc524892b3d8e85f893e73","businessId":"123456789012345","name":"Customer advertising","currency":"EUR","timezoneId":1}; // \Zernio\Model\CreateAdAccountRequest
$idempotency_key = 'idempotency_key_example'; // string | Optional client-generated unique key (e.g. a UUID) that makes retries safe.  - Same key + same body: replays the original response. - Same key + different body: 422. - Key still processing: 409.  A request cut off mid-handler (e.g. by a function timeout) can leave its key in progress, answering 409 until the key expires after 24 hours.  On the Ads create, boost and duplicate endpoints, a same-body retry runs again once the cut-off request started more than 15 minutes ago.

try {
    $result = $apiInstance->createAdAccount($create_ad_account_request, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->createAdAccount: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_ad_account_request** | [**\Zernio\Model\CreateAdAccountRequest**](../Model/CreateAdAccountRequest.md)|  | |
| **idempotency_key** | **string**| Optional client-generated unique key (e.g. a UUID) that makes retries safe.  - Same key + same body: replays the original response. - Same key + different body: 422. - Key still processing: 409.  A request cut off mid-handler (e.g. by a function timeout) can leave its key in progress, answering 409 until the key expires after 24 hours.  On the Ads create, boost and duplicate endpoints, a same-body retry runs again once the cut-off request started more than 15 minutes ago. | [optional] |

### Return type

[**\Zernio\Model\CreateAdAccount200Response**](../Model/CreateAdAccount200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createAdLabel()`

```php
createAdLabel($create_ad_label_request): \Zernio\Model\CreateAdLabel201Response
```

Create a Google Ads label

Creates a Google Ads label you can then attach to campaigns, ad groups, ads and keywords to organize and filter them.  Attach it to campaigns, ad groups, ads and keywords with `POST /v1/ads/labels/{labelId}/assignments`. Label names are unique per customer; a duplicate is a 400.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_ad_label_request = new \Zernio\Model\CreateAdLabelRequest(); // \Zernio\Model\CreateAdLabelRequest

try {
    $result = $apiInstance->createAdLabel($create_ad_label_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->createAdLabel: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_ad_label_request** | [**\Zernio\Model\CreateAdLabelRequest**](../Model/CreateAdLabelRequest.md)|  | |

### Return type

[**\Zernio\Model\CreateAdLabel201Response**](../Model/CreateAdLabel201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createAdNegativeKeywordList()`

```php
createAdNegativeKeywordList($create_ad_negative_keyword_list_request, $idempotency_key): \Zernio\Model\CreateAdNegativeKeywordList201Response
```

Create a negative keyword list

Creates a shared Google Ads negative keyword list, optionally with starting keywords; it is not attached to any campaign yet.  Creates one Google Ads shared negative keyword list with optional initial keywords in a single atomic mutation. Daily quota is reserved for every mutate item, so large batches may return 429 before any change. This operation is not idempotent. The list is not attached to any campaign.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_ad_negative_keyword_list_request = {"accountId":"69ce75d483e990e1c01ccfe4","adAccountId":"9122445560","name":"Excluded searches","keywords":["free",{"text":"jobs","matchType":"phrase"}]}; // \Zernio\Model\CreateAdNegativeKeywordListRequest
$idempotency_key = 'idempotency_key_example'; // string | Optional client-generated unique key (e.g. a UUID) that makes retries safe.  - Same key + same body: replays the original response. - Same key + different body: 422. - Key still processing: 409.  A request cut off mid-handler (e.g. by a function timeout) can leave its key in progress, answering 409 until the key expires after 24 hours.  On the Ads create, boost and duplicate endpoints, a same-body retry runs again once the cut-off request started more than 15 minutes ago.

try {
    $result = $apiInstance->createAdNegativeKeywordList($create_ad_negative_keyword_list_request, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->createAdNegativeKeywordList: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_ad_negative_keyword_list_request** | [**\Zernio\Model\CreateAdNegativeKeywordListRequest**](../Model/CreateAdNegativeKeywordListRequest.md)|  | |
| **idempotency_key** | **string**| Optional client-generated unique key (e.g. a UUID) that makes retries safe.  - Same key + same body: replays the original response. - Same key + different body: 422. - Key still processing: 409.  A request cut off mid-handler (e.g. by a function timeout) can leave its key in progress, answering 409 until the key expires after 24 hours.  On the Ads create, boost and duplicate endpoints, a same-body retry runs again once the cut-off request started more than 15 minutes ago. | [optional] |

### Return type

[**\Zernio\Model\CreateAdNegativeKeywordList201Response**](../Model/CreateAdNegativeKeywordList201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createCustomConversion()`

```php
createCustomConversion($account_id, $create_custom_conversion_request): \Zernio\Model\CustomConversionResult
```

Create custom conversion

The first path of `POST /v1/ads/conversions/custom-conversions` (`createAdCustomConversion`), which does the same with `accountId` as a parameter. It keeps working.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Meta ads SocialAccount id.
$create_custom_conversion_request = new \Zernio\Model\CreateCustomConversionRequest(); // \Zernio\Model\CreateCustomConversionRequest

try {
    $result = $apiInstance->createCustomConversion($account_id, $create_custom_conversion_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->createCustomConversion: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Meta ads SocialAccount id. | |
| **create_custom_conversion_request** | [**\Zernio\Model\CreateCustomConversionRequest**](../Model/CreateCustomConversionRequest.md)|  | |

### Return type

[**\Zernio\Model\CustomConversionResult**](../Model/CustomConversionResult.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createHighDemandPeriod()`

```php
createHighDemandPeriod($create_high_demand_period_request): \Zernio\Model\CreateHighDemandPeriod201Response
```

Schedule a budget increase

Schedules a temporary budget increase on a Meta campaign or ad set for a busy period, like Black Friday or a launch.  Same target rule as the GET: exactly one of `campaignId` / `adSetId`.  ### Meta constraints  - `timeStart` / `timeEnd` must fall on a 15-minute boundary. - A campaign cannot mix `ABSOLUTE` and `MULTIPLIER` across its schedules. The second type is rejected with \"Can't mix your budget scaling selection\". - Window rules (must sit inside the campaign's run dates, minimum lead time, no overlap) are Meta's, and its message is forwarded verbatim.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_high_demand_period_request = new \Zernio\Model\CreateHighDemandPeriodRequest(); // \Zernio\Model\CreateHighDemandPeriodRequest

try {
    $result = $apiInstance->createHighDemandPeriod($create_high_demand_period_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->createHighDemandPeriod: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_high_demand_period_request** | [**\Zernio\Model\CreateHighDemandPeriodRequest**](../Model/CreateHighDemandPeriodRequest.md)|  | |

### Return type

[**\Zernio\Model\CreateHighDemandPeriod201Response**](../Model/CreateHighDemandPeriod201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createManagedAdAccountPagePortfolio()`

```php
createManagedAdAccountPagePortfolio($platform, $managed_ad_account_id, $create_managed_ad_account_page_portfolio_request): \Zernio\Model\ConnectManagedAdAccountPage200Response
```

Create a business portfolio for the Page

For a Page outside any business portfolio (`nextAction.type: create_business_portfolio`): Zernio creates a portfolio with your own Facebook connection, named after the Page unless `name` says otherwise, adds the Page to it and shares it. Meta keeps the portfolio permanently, so send `consent: true` only after the person agreed to `nextAction.consent`.  - 409 `invalid_resource_state`: the Page is not waiting for a business portfolio, your Facebook connection lacks the `business_management` permission (reconnect it), or you do not have full control of the Page.  Answers 404 unless ad accounts by Zernio are enabled for the account's workspace, and for an account you cannot reach. Needs an owner or billing admin of that workspace with access to every profile, through a full-access key or a signed-in session.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$platform = 'platform_example'; // string
$managed_ad_account_id = 'managed_ad_account_id_example'; // string | The ad account by Zernio's id.
$create_managed_ad_account_page_portfolio_request = new \Zernio\Model\CreateManagedAdAccountPagePortfolioRequest(); // \Zernio\Model\CreateManagedAdAccountPagePortfolioRequest

try {
    $result = $apiInstance->createManagedAdAccountPagePortfolio($platform, $managed_ad_account_id, $create_managed_ad_account_page_portfolio_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->createManagedAdAccountPagePortfolio: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **platform** | **string**|  | |
| **managed_ad_account_id** | **string**| The ad account by Zernio&#39;s id. | |
| **create_managed_ad_account_page_portfolio_request** | [**\Zernio\Model\CreateManagedAdAccountPagePortfolioRequest**](../Model/CreateManagedAdAccountPagePortfolioRequest.md)|  | |

### Return type

[**\Zernio\Model\ConnectManagedAdAccountPage200Response**](../Model/ConnectManagedAdAccountPage200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createManagedAdsDocumentUpload()`

```php
createManagedAdsDocumentUpload($create_managed_ads_document_upload_request): \Zernio\Model\CreateManagedAdsDocumentUpload201Response
```

Get an upload link for a verification document

A 15-minute upload link for a document Google's advertiser verification uses, as a PDF, JPEG or PNG of up to 10 MB.  - A business's company registration document, sent with the application. - What Google asks for later (a `googleVerifications` entry is `documents_needed`): the representative's photo ID or a missing registration document.  PUT the file to `uploadUrl` with exactly `contentType`, then send `documentKey` as `registrationDocumentKey` to `POST /v1/ads/managed/enrollment`, or as `representativeIdDocumentKey` or `registrationDocumentKey` to `PATCH /v1/ads/managed/enrollment`. Only Zernio staff can read the file. An upload never attached expires after 7 days.  Answers 404 unless ad accounts by Zernio are enabled for your workspace. Needs an owner or billing admin with access to every profile, through a full-access key or a signed-in session.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_managed_ads_document_upload_request = new \Zernio\Model\CreateManagedAdsDocumentUploadRequest(); // \Zernio\Model\CreateManagedAdsDocumentUploadRequest

try {
    $result = $apiInstance->createManagedAdsDocumentUpload($create_managed_ads_document_upload_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->createManagedAdsDocumentUpload: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_managed_ads_document_upload_request** | [**\Zernio\Model\CreateManagedAdsDocumentUploadRequest**](../Model/CreateManagedAdsDocumentUploadRequest.md)|  | |

### Return type

[**\Zernio\Model\CreateManagedAdsDocumentUpload201Response**](../Model/CreateManagedAdsDocumentUpload201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createManagedAdsEnrollment()`

```php
createManagedAdsEnrollment($create_managed_ads_enrollment_request): \Zernio\Model\CreateManagedAdsEnrollment201Response
```

Apply for ad accounts by Zernio

Applies for ad accounts by Zernio: Meta and Google ad accounts Zernio opens and pays for, funded from your balance. Media spend is passed through at the amount the platforms bill, with no Zernio spend fee.  One application per business: an agency, or a platform for its customers, applies once for each business it advertises for. Each is verified on its own; one Zernio approved opens more ad accounts without applying again.  No email verification code is sent. Businesses can omit `vatId` and go through the same automatic checks. A clean application can be approved and a requested account can open with $5 in the balance.  To add the number later, send `vatId` to `PATCH /v2/ads/managed-businesses/{enrollmentId}` with the same API key. Use `enrollment.id` from this response. This works after approval without reopening review or pausing the account.  If Google requests business verification and we cannot retrieve the registration document without the number, `managed_ads.verification.action_needed` includes the action `upload_documents` and the deadline when Google provides one (usually about 30 days). Provide the tax ID or upload a registration document by then.  In the dashboard, unfunded workspaces add a first top-up or save a card for auto-recharge on the final step (skipped for already-funded owners and internal-billing workspaces).  Unfunded workspaces can still create an enrollment through the API. Its `201` response includes `next_action` with a hosted link for a first top-up. The owner can follow it to fund the balance before approval opens the account.  Ad accounts by Zernio are paid from the usage balance, so the workspace must be on usage-based billing. Send `switchBilling: true` to switch a per-seat workspace in the same request, with the rules and permission of `POST /v1/billing/upgrade-to-metronome`.  - Only `legalName` and `website` are required. - A tax ID with a known country format that is malformed is rejected with HTTP 400, `invalid_field_value`, and `param: vatId`. VIES validity is different: a VIES-invalid or temporarily unverifiable number is returned as an enrollment warning. - When omitted, `entityType`, `country`, `industry`, `contactName`, and `contactEmail` are derived automatically from the VAT ID, website, and workspace. - Consent is implied under the Terms of Service; documents are requested later via PATCH only if Google advertiser verification asks.  ### Errors  - 400 `missing_required_field` on `country`: `country` was omitted and could not be inferred from `vatId`, address, website ccTLD or workspace billing. - 400 `invalid_field_value` on `country`: sanctioned/blocked country (Cuba, Iran, North Korea, Russia). - 400 `invalid_field_value` on `vatId`: malformed tax ID for the resolved country. Fix the format before applying. - 402 `payment_method_required`: `switchBilling` needs a card first. Nothing changed; `details.switch` and `details.pricing` say so. - 409 `invalid_resource_state` (`details.reason: enrollment_exists`, with `details.enrollmentId`): the same business (same tax id, else same legal name and country) already applied or is approved. - 409 `invalid_resource_state` (`details.reason: application_not_approved`, with `details.enrollmentId`): rejected before. In a workspace with an approved business, only re-applying for a rejected business fails here; other businesses apply independently. Re-applications go through support. - 409 `usage_billing_required`: the workspace has a conflicting subscription (for example an active per-seat or Shopify plan) and `switchBilling` was not sent. Workspaces without a conflicting subscription are switched to usage-based billing automatically. `details.action` explains the required next step and `details.pricing` compares the plan with usage-based billing.  Answers 404 unless ad accounts by Zernio are enabled for your workspace. Needs an owner or billing admin with access to every profile, through a full-access key or a signed-in session.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_managed_ads_enrollment_request = new \Zernio\Model\CreateManagedAdsEnrollmentRequest(); // \Zernio\Model\CreateManagedAdsEnrollmentRequest

try {
    $result = $apiInstance->createManagedAdsEnrollment($create_managed_ads_enrollment_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->createManagedAdsEnrollment: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_managed_ads_enrollment_request** | [**\Zernio\Model\CreateManagedAdsEnrollmentRequest**](../Model/CreateManagedAdsEnrollmentRequest.md)|  | |

### Return type

[**\Zernio\Model\CreateManagedAdsEnrollment201Response**](../Model/CreateManagedAdsEnrollment201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createValueRuleSet()`

```php
createValueRuleSet($create_value_rule_set_request): \Zernio\Model\CreateValueRuleSet201Response
```

Create a value rule set

Creates a Meta value rule set that raises or lowers bids for chosen audience segments, ready to attach to ad sets.  Creates a value rule set on the ad account (Meta's `POST /act_X/value_rule_set`). Attach the returned id to an ad set with `valueRuleSetId` on `POST /v1/ads/create` or `PUT /v1/ads/ad-sets/{adSetId}`.  ### Rule order is semantic  Rules are evaluated in array order and only the first matching rule adjusts the bid for an overlapping audience.  ### Adjustment  `adjustValue` is an unsigned magnitude in percent; the direction lives in `adjustSign`. There is no signed field and 0 is out of range.  - `INCREASE` accepts 1-1000. - `DECREASE` accepts 1-90.  ### Criteria  `criteriaValueTypes` is positionally paired with `criteriaValues` (same length, same order). Every type is the literal `\"NONE\"` except on `LOCATION`.  `LOCATION` uses `LOCATION_COUNTRY` / `LOCATION_REGION` / `LOCATION_CITY` / `LOCATION_COMSCORE_MARKET` and may mix them within one criterion. Location values are Targeting-Search keys: a two-letter country code for `LOCATION_COUNTRY`, a numeric key for the rest.  `LOCATION_DMA` was replaced by `LOCATION_COMSCORE_MARKET` on 2026-06-22 and rules using DMAs are no longer active, so this API rejects it.  `AUDIENCE_LABEL` values (e.g. `HIGH_VALUE`) are applied to a Custom Audience in Ads Manager. There is no API to provision them, so label strings are passed through unvalidated and a typo produces a rule that never fires.  ### Read-only in Ads Manager  Ads Manager turns a rule set read-only (this API stays editable) when a rule uses:  - more than 2 criteria - a custom age range - the placements `FB_MARKETPLACE`, `FB_SEARCH`, `FB_VIDEO` or `IG_EXPLORE`  ### Limits  - 6 rule sets per ad account (enforced by Meta, not here) - 10 rules per set - 4 criteria per rule

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_value_rule_set_request = new \Zernio\Model\CreateValueRuleSetRequest(); // \Zernio\Model\CreateValueRuleSetRequest

try {
    $result = $apiInstance->createValueRuleSet($create_value_rule_set_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->createValueRuleSet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_value_rule_set_request** | [**\Zernio\Model\CreateValueRuleSetRequest**](../Model/CreateValueRuleSetRequest.md)|  | |

### Return type

[**\Zernio\Model\CreateValueRuleSet201Response**](../Model/CreateValueRuleSet201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createZernioManagedAdAccount()`

```php
createZernioManagedAdAccount($platform, $create_zernio_managed_ad_account_request, $idempotency_key): \Zernio\Model\OpenedManagedAdAccount
```

Open an ad account by Zernio

\"Create an ad account with Zernio\": opens a Meta or Google ad account that Zernio owns and pays for, in the profile, funded from your USD balance. Reuse your `Idempotency-Key` for retries.  For 24 hours after a funding wait, a keyless retry for the same workspace, business, profile, platform and account name returns the same account, even after it opens. Use a new key or a different name to request another account.  Accounts default to `USD`. Workspaces enabled for multi-currency can also open `EUR` or `GBP` accounts (immutable after creation, settled against your USD balance at 0% pass-through using the locked daily ECB reference rate).  Google Ads (`googleads`) is available to every workspace. Meta (`metaads`) is not offered yet and answers 404.  - 201 `state: open`: the account is open. `account.accountId` is the ads account id to use with the other ads endpoints. - 202 `state: requested`: check `waitingFor` for `enrollment` (pending approval), `funding` (add the amount in `message`), `capacity` (queued, nothing needed now) or `provisioning` (being created). Follow the saved account with `GET /v1/ads/budget` until its `state` is `open`.  On Meta, ads run as one of your Facebook Pages shared with Zernio's portfolio: `account.pageConnection` is that step (see `POST /v1/connect/metaads/zernio-managed/{managedAdAccountId}/page`).  A workspace can hold many businesses (an agency, or a platform for its customers): each account opens for one of them (`enrollmentId`), under its legal name, and its ads are checked against its website. A business Zernio approved opens more accounts without applying again.  ### Errors  - 400 `missing_required_field` on `enrollmentId` (`details.reason: enrollment_required`): the workspace has several businesses and neither `enrollmentId` nor an exact `customerLegalName` names one. `details.enrollments` lists them. - 404 on `enrollmentId`: no such business in the workspace. - 409 `invalid_resource_state`: the business's application was rejected. - 404: the profile is not found, or the network is not offered. - 409 `usage_billing_required`: the workspace has a conflicting subscription (for example an active per-seat or Shopify plan); `details.action` explains the required next step. Workspaces without a conflicting subscription are switched automatically. - 402 `workspace_billing_required`: the workspace has no billing account yet and the owner's free tier is already used on another workspace (free-tier workspaces are auto-provisioned).  Answers 404 unless ad accounts by Zernio are enabled for the profile's workspace and the network (`platform`) is offered. Needs an owner or billing admin of the profile's workspace with access to every profile, through a full-access key or a signed-in session.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$platform = 'platform_example'; // string
$create_zernio_managed_ad_account_request = new \Zernio\Model\CreateZernioManagedAdAccountRequest(); // \Zernio\Model\CreateZernioManagedAdAccountRequest
$idempotency_key = 'idempotency_key_example'; // string | Optional client-generated unique key (e.g. a UUID) that makes retries safe.  - Same key + same body: replays the original response. - Same key + different body: 422. - Key still processing: 409.  A request cut off mid-handler (e.g. by a function timeout) can leave its key in progress, answering 409 until the key expires after 24 hours.  On the Ads create, boost and duplicate endpoints, a same-body retry runs again once the cut-off request started more than 15 minutes ago.

try {
    $result = $apiInstance->createZernioManagedAdAccount($platform, $create_zernio_managed_ad_account_request, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->createZernioManagedAdAccount: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **platform** | **string**|  | |
| **create_zernio_managed_ad_account_request** | [**\Zernio\Model\CreateZernioManagedAdAccountRequest**](../Model/CreateZernioManagedAdAccountRequest.md)|  | |
| **idempotency_key** | **string**| Optional client-generated unique key (e.g. a UUID) that makes retries safe.  - Same key + same body: replays the original response. - Same key + different body: 422. - Key still processing: 409.  A request cut off mid-handler (e.g. by a function timeout) can leave its key in progress, answering 409 until the key expires after 24 hours.  On the Ads create, boost and duplicate endpoints, a same-body retry runs again once the cut-off request started more than 15 minutes ago. | [optional] |

### Return type

[**\Zernio\Model\OpenedManagedAdAccount**](../Model/OpenedManagedAdAccount.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteAdComment()`

```php
deleteAdComment($ad_id, $comment_id, $since, $until): \Zernio\Model\ReplyToAdComment200Response
```

Delete an ad comment

Delete your own TikTok ad comment or reply. TikTok must return can_delete=true for the comment. Other users' comments can be hidden instead.  Requires Ads access. The ad is resolved within the caller's accessible profiles.  ### Identity resolution  Unknown identity and video item fields are resolved only when needed for this action, then persisted for reuse. Comment-specific fields take precedence.  ### Comment lookup  Before moderation, Zernio verifies that the comment belongs to this ad using TikTok's ad-group comment listing.  - The default search window is the last 30 days. - Use since/until for older comments, with at most 30 days between the dates. - Lookups scan at most 2,000 ad-group comments; narrow the date window if exceeded.  ### Errors  - 404 ad_not_found: TikTok no longer returns the ad needed to resolve identity. Check deletion or archival in TikTok Ads Manager. Listing can still succeed. - 403 feature_not_available: unsupported or unavailable identity. - 403 insufficient_permissions: denied access to ad details. Comes with reconnect guidance and the upstream platformError. - 501 feature_not_available (Meta): with guidance to use the existing inbox comment endpoints and the account/post IDs from GET /v1/ads/{adId}/comments.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$ad_id = 'ad_id_example'; // string | Internal Zernio ad ID or indexed platform ad ID.
$comment_id = 'comment_id_example'; // string | TikTok comment ID from the ad comment listing. A Meta comment ID (post_comment) answers 501 with the inbox comment endpoints to use.
$since = 'since_example'; // string | Start date of the comment lookup window, as YYYY-MM-DD or an ISO 8601 date-time with Z or an offset (its UTC date is used). Defaults to 30 days before until.
$until = 'until_example'; // string | End date of the comment lookup window, as YYYY-MM-DD or an ISO 8601 date-time with Z or an offset (its UTC date is used). Defaults to today in UTC.

try {
    $result = $apiInstance->deleteAdComment($ad_id, $comment_id, $since, $until);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->deleteAdComment: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **ad_id** | **string**| Internal Zernio ad ID or indexed platform ad ID. | |
| **comment_id** | **string**| TikTok comment ID from the ad comment listing. A Meta comment ID (post_comment) answers 501 with the inbox comment endpoints to use. | |
| **since** | **string**| Start date of the comment lookup window, as YYYY-MM-DD or an ISO 8601 date-time with Z or an offset (its UTC date is used). Defaults to 30 days before until. | [optional] |
| **until** | **string**| End date of the comment lookup window, as YYYY-MM-DD or an ISO 8601 date-time with Z or an offset (its UTC date is used). Defaults to today in UTC. | [optional] |

### Return type

[**\Zernio\Model\ReplyToAdComment200Response**](../Model/ReplyToAdComment200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteAdNegativeKeywordList()`

```php
deleteAdNegativeKeywordList($list_id, $account_id, $stage, $idempotency_key, $ad_account_id, $customer_id, $platform): \Zernio\Model\DeleteAdNegativeKeywordList200Response
```

Delete a negative keyword list

Deletes a shared Google Ads negative keyword list; detach it from every campaign first.  Detach it from all campaigns first; an in-use list is rejected. Only NEGATIVE_KEYWORDS shared sets are supported.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$list_id = 'list_id_example'; // string
$account_id = 'account_id_example'; // string
$stage = True; // bool | Send true to store this write as a staged change instead of applying it. The response is `202` with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later.
$idempotency_key = 'idempotency_key_example'; // string | Optional client-generated unique key (e.g. a UUID) that makes retries safe.  - Same key + same body: replays the original response. - Same key + different body: 422. - Key still processing: 409.  A request cut off mid-handler (e.g. by a function timeout) can leave its key in progress, answering 409 until the key expires after 24 hours.  On the Ads create, boost and duplicate endpoints, a same-body retry runs again once the cut-off request started more than 15 minutes ago.
$ad_account_id = 'ad_account_id_example'; // string
$customer_id = 'customer_id_example'; // string
$platform = 'platform_example'; // string

try {
    $result = $apiInstance->deleteAdNegativeKeywordList($list_id, $account_id, $stage, $idempotency_key, $ad_account_id, $customer_id, $platform);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->deleteAdNegativeKeywordList: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **list_id** | **string**|  | |
| **account_id** | **string**|  | |
| **stage** | **bool**| Send true to store this write as a staged change instead of applying it. The response is &#x60;202&#x60; with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later. | [optional] |
| **idempotency_key** | **string**| Optional client-generated unique key (e.g. a UUID) that makes retries safe.  - Same key + same body: replays the original response. - Same key + different body: 422. - Key still processing: 409.  A request cut off mid-handler (e.g. by a function timeout) can leave its key in progress, answering 409 until the key expires after 24 hours.  On the Ads create, boost and duplicate endpoints, a same-body retry runs again once the cut-off request started more than 15 minutes ago. | [optional] |
| **ad_account_id** | **string**|  | [optional] |
| **customer_id** | **string**|  | [optional] |
| **platform** | **string**|  | [optional] |

### Return type

[**\Zernio\Model\DeleteAdNegativeKeywordList200Response**](../Model/DeleteAdNegativeKeywordList200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteValueRuleSet()`

```php
deleteValueRuleSet($value_rule_set_id, $account_id, $stage): \Zernio\Model\DeleteValueRuleSet200Response
```

Delete a value rule set

Deletes a Meta value rule set (detach it from ad sets first, since they are not changed here).  Deletes the rule set (Meta's `POST /{value-rule-set-id}/delete_rule_set`, a custom action edge rather than an HTTP DELETE on its side). Ad sets pointing at it are not modified here; detach them first with `valueRulesApplied: false` on `PUT /v1/ads/ad-sets/{adSetId}`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$value_rule_set_id = 'value_rule_set_id_example'; // string | Platform value rule set id.
$account_id = 'account_id_example'; // string | Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token.
$stage = True; // bool | Send true to store this write as a staged change instead of applying it. The response is `202` with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later.

try {
    $result = $apiInstance->deleteValueRuleSet($value_rule_set_id, $account_id, $stage);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->deleteValueRuleSet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **value_rule_set_id** | **string**| Platform value rule set id. | |
| **account_id** | **string**| Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token. | |
| **stage** | **bool**| Send true to store this write as a staged change instead of applying it. The response is &#x60;202&#x60; with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later. | [optional] |

### Return type

[**\Zernio\Model\DeleteValueRuleSet200Response**](../Model/DeleteValueRuleSet200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `detachAdLabel()`

```php
detachAdLabel($label_id, $account_id, $stage, $ad_account_id, $customer_id, $campaign_ids, $ad_set_ids, $ad_ids, $keyword_ids): \Zernio\Model\DetachAdLabel200Response
```

Detach a Google Ads label

Removes a Google Ads label from the campaigns, ad groups, ads or keywords you name, skipping any that do not have it.  Idempotent; a target without the label is counted in `unchanged`. Fields go in the query string. A JSON body with the same fields is also accepted and, when sent, the query string is ignored.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$label_id = 'label_id_example'; // string | Google label id
$account_id = 'account_id_example'; // string | Zernio Google Ads connection id.
$stage = True; // bool | Send true to store this write as a staged change instead of applying it. The response is `202` with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later.
$ad_account_id = 'ad_account_id_example'; // string | Platform ad account ID (Google customer ID, digits only). Required when the connection has multiple customers.
$customer_id = 'customer_id_example'; // string | Alias of adAccountId, kept for existing callers
$campaign_ids = array('campaign_ids_example'); // string[] | Google campaign ids. Repeat the parameter or pass a comma-separated list.
$ad_set_ids = array('ad_set_ids_example'); // string[] | Google ad group ids. Repeat the parameter or pass a comma-separated list.
$ad_ids = array('ad_ids_example'); // string[] | Google ad group ad ids, {adGroupId}~{adId}. Repeat the parameter or pass a comma-separated list.
$keyword_ids = array('keyword_ids_example'); // string[] | Google keyword criterion ids, {adGroupId}~{criterionId}. Repeat the parameter or pass a comma-separated list.

try {
    $result = $apiInstance->detachAdLabel($label_id, $account_id, $stage, $ad_account_id, $customer_id, $campaign_ids, $ad_set_ids, $ad_ids, $keyword_ids);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->detachAdLabel: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **label_id** | **string**| Google label id | |
| **account_id** | **string**| Zernio Google Ads connection id. | |
| **stage** | **bool**| Send true to store this write as a staged change instead of applying it. The response is &#x60;202&#x60; with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later. | [optional] |
| **ad_account_id** | **string**| Platform ad account ID (Google customer ID, digits only). Required when the connection has multiple customers. | [optional] |
| **customer_id** | **string**| Alias of adAccountId, kept for existing callers | [optional] |
| **campaign_ids** | [**string[]**](../Model/string.md)| Google campaign ids. Repeat the parameter or pass a comma-separated list. | [optional] |
| **ad_set_ids** | [**string[]**](../Model/string.md)| Google ad group ids. Repeat the parameter or pass a comma-separated list. | [optional] |
| **ad_ids** | [**string[]**](../Model/string.md)| Google ad group ad ids, {adGroupId}~{adId}. Repeat the parameter or pass a comma-separated list. | [optional] |
| **keyword_ids** | [**string[]**](../Model/string.md)| Google keyword criterion ids, {adGroupId}~{criterionId}. Repeat the parameter or pass a comma-separated list. | [optional] |

### Return type

[**\Zernio\Model\DetachAdLabel200Response**](../Model/DetachAdLabel200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `disputeManagedAdReview()`

```php
disputeManagedAdReview($ad_id, $dispute_managed_ad_review_request): \Zernio\Model\DisputeManagedAdReview200Response
```

Ask a person to review an ad

\"Ask a person to review\": once per ad that did not pass the Zernio check. Zernio checks it again, usually within 24 hours (`stage: staff_review`, `expectedBy`). Repeating it answers the review as it stands.  ### Errors  - 404 `resource_not_found`: no review of this ad in your workspace. - 409 `invalid_resource_state`: only an ad that did not pass (`status: rejected`) can be reviewed again.  Answers 404 unless ad accounts by Zernio are enabled for your workspace and Zernio's reviewers are on. Needs a full-access key or a signed-in session (a profile-scoped key answers 403), and a role that manages the workspace's billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$ad_id = 'ad_id_example'; // string | The Zernio ad id.
$dispute_managed_ad_review_request = new \Zernio\Model\DisputeManagedAdReviewRequest(); // \Zernio\Model\DisputeManagedAdReviewRequest

try {
    $result = $apiInstance->disputeManagedAdReview($ad_id, $dispute_managed_ad_review_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->disputeManagedAdReview: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **ad_id** | **string**| The Zernio ad id. | |
| **dispute_managed_ad_review_request** | [**\Zernio\Model\DisputeManagedAdReviewRequest**](../Model/DisputeManagedAdReviewRequest.md)|  | [optional] |

### Return type

[**\Zernio\Model\DisputeManagedAdReview200Response**](../Model/DisputeManagedAdReview200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `editAdNegativeKeywordListKeywords()`

```php
editAdNegativeKeywordListKeywords($list_id, $edit_ad_negative_keyword_list_keywords_request, $idempotency_key): \Zernio\Model\ReplaceAdNegativeKeywordListKeywords200Response
```

Add or remove negative list keywords

Adds and removes single keywords in a shared Google Ads negative keyword list without resending the full set, affecting every campaign that uses the list.  - `remove` matches by normalized text and match type, and wins over `add` for the same keyword. - Keywords already in the list are not added twice; keywords not in it are skipped on remove. - Creates and removals are applied atomically in one mutation.  ### Quota  Each create or removal consumes one daily operation; the entire batch must fit the remaining quota.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$list_id = 'list_id_example'; // string
$edit_ad_negative_keyword_list_keywords_request = {"accountId":"69ce75d483e990e1c01ccfe4","adAccountId":"9122445560","add":["free"],"remove":[{"text":"jobs","matchType":"phrase"}]}; // \Zernio\Model\EditAdNegativeKeywordListKeywordsRequest
$idempotency_key = 'idempotency_key_example'; // string | Optional client-generated unique key (e.g. a UUID) that makes retries safe.  - Same key + same body: replays the original response. - Same key + different body: 422. - Key still processing: 409.  A request cut off mid-handler (e.g. by a function timeout) can leave its key in progress, answering 409 until the key expires after 24 hours.  On the Ads create, boost and duplicate endpoints, a same-body retry runs again once the cut-off request started more than 15 minutes ago.

try {
    $result = $apiInstance->editAdNegativeKeywordListKeywords($list_id, $edit_ad_negative_keyword_list_keywords_request, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->editAdNegativeKeywordListKeywords: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **list_id** | **string**|  | |
| **edit_ad_negative_keyword_list_keywords_request** | [**\Zernio\Model\EditAdNegativeKeywordListKeywordsRequest**](../Model/EditAdNegativeKeywordListKeywordsRequest.md)|  | |
| **idempotency_key** | **string**| Optional client-generated unique key (e.g. a UUID) that makes retries safe.  - Same key + same body: replays the original response. - Same key + different body: 422. - Key still processing: 409.  A request cut off mid-handler (e.g. by a function timeout) can leave its key in progress, answering 409 until the key expires after 24 hours.  On the Ads create, boost and duplicate endpoints, a same-body retry runs again once the cut-off request started more than 15 minutes ago. | [optional] |

### Return type

[**\Zernio\Model\ReplaceAdNegativeKeywordListKeywords200Response**](../Model/ReplaceAdNegativeKeywordListKeywords200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAdAccountBilling()`

```php
getAdAccountBilling($account_id, $ad_account_id): \Zernio\Model\GetAdAccountBilling200Response
```

Get ad account billing

Reads the payments accounts a Google Ads account can be billed to, plus its billing setups and account budgets.  ### Payments accounts  Payments accounts come from Google's PaymentsAccountService, read as the manager above the customer. They are the monthly invoicing (consolidated billing) accounts of that manager.  An empty `paymentsAccounts` means the manager has no monthly invoicing, so billing cannot be set up through the API and has to be added in Google Ads.  ### Billing setups and budgets  Billing setups and account budgets are read live from Google with their status. Results are cached for 10 minutes and dropped on every setup through Zernio.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Google ads SocialAccount id.
$ad_account_id = 'ad_account_id_example'; // string | Google Ads customer id, digits only. Defaults to the connection's selected customer.

try {
    $result = $apiInstance->getAdAccountBilling($account_id, $ad_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->getAdAccountBilling: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Google ads SocialAccount id. | |
| **ad_account_id** | **string**| Google Ads customer id, digits only. Defaults to the connection&#39;s selected customer. | [optional] |

### Return type

[**\Zernio\Model\GetAdAccountBilling200Response**](../Model/GetAdAccountBilling200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAdAccountFinance()`

```php
getAdAccountFinance($account_id, $ad_account_id): \Zernio\Model\GetAdAccountFinance200Response
```

Ad account finances

Shows a Meta ad account's balance, total spend, spend cap and funding source.  Finances of one Meta ad account: prepaid `balance`, lifetime `amountSpent`, account `spendCap` (null = no cap) and the `fundingSource`. Money values are converted from Meta's minor units to whole units of `currency`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token.
$ad_account_id = 'ad_account_id_example'; // string | Meta ad account id (act_<n>).

try {
    $result = $apiInstance->getAdAccountFinance($account_id, $ad_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->getAdAccountFinance: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token. | |
| **ad_account_id** | **string**| Meta ad account id (act_&lt;n&gt;). | |

### Return type

[**\Zernio\Model\GetAdAccountFinance200Response**](../Model/GetAdAccountFinance200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAdAccountHealth()`

```php
getAdAccountHealth($account_id, $ad_account_id): \Zernio\Model\GetAdAccountHealth200Response
```

Check an ad account before creating ads

Checks whether a Meta ad account can run ads right now, with a fix link for each problem.  ### What is checked  - the account status - the payment method - the account spending limit - the Facebook Page and its Instagram account - the Page's Lead Ads terms - the newest pixel event - the WhatsApp number linked to the Page - the last refusal Meta gave a create or boost for a reason only the account owner can fix (`last_refusal`, see below)  Each check reads on its own: one this connection cannot see comes back `unknown` instead of failing the request.  ### Remembered refusals  Meta cannot be asked about a code 31 security check up front. So `last_refusal` reports the last refusal of this kind that a create or boost met:  - a code 31 security check or a temporary block, remembered for the connection (`accountId`) - a payment method, the non-discrimination policy or a disabled account, remembered for the ad account  It stays until a later create succeeds, or for 7 days (1 day for a temporary block).  ### Reading the result  - `ready` is `false` when a create or boost would be refused. `blockers` lists why, each with the `code` a refused create returns (`ad_account_unusable`, `ad_account_payment_required`, `linked_account_required`, `meta_security_check_required`, `ad_account_policy_not_accepted`, ...), a `hint` and a `fix` link. - `status` is `blocked` when any check is `error`, `attention` when one is `warning`, else `ok`. It also counts problems that stop delivery but not a create, such as a reached spending limit, so `status` can be `blocked` while `ready` is `true`. - A check that is not `ok` carries the `code` of the create refusal it explains, when there is one: `lead_terms` (`missing`) carries `lead_ads_terms_not_accepted`, which only lead ads hit. - `missing` marks an optional asset that is not set up (a pixel): only the ads that need it are affected. - `page` describes the Page that `POST /v1/ads/create` uses without `pageId`. When `accountId` is a Facebook or Instagram account with a different Page, its `hint` says so. Without `pageId`, messaging, click-to-WhatsApp and call ads sent with that `accountId` use that account's own Page. - `whatsapp` is `ok` with the number when Meta returns it, else `unknown`: Meta does not share a Page's WhatsApp number with every app, so an empty field is not proof that no number is linked. - An unsettled balance (`account_status` 3) is a `warning`: Meta still accepts creates on it while a payment method is set. - A `fix.url` is either a Meta page or a Zernio dashboard path (starting with `/`).  ### validateOnly  `POST /v1/ads/create` and `POST /v1/ads/boost` with `validateOnly: true` run the account status and payment checks first. A blocked account answers the same `code` with `details.hint` and `details.fix`, without a Meta dry run (Meta counts dry runs as ad writes).  They read the account state cached for up to 5 minutes. This endpoint always reads it fresh and refreshes that cache.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token.
$ad_account_id = act_123; // string | Meta ad account id (act_<n>).

try {
    $result = $apiInstance->getAdAccountHealth($account_id, $ad_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->getAdAccountHealth: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token. | |
| **ad_account_id** | **string**| Meta ad account id (act_&lt;n&gt;). | |

### Return type

[**\Zernio\Model\GetAdAccountHealth200Response**](../Model/GetAdAccountHealth200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAdAccountHierarchy()`

```php
getAdAccountHierarchy($account_id, $ad_account_id, $customer_id): \Zernio\Model\GetAdAccountHierarchy200Response
```

Get manager account hierarchy

Shows the Google Ads manager (MCC) and client account tree for a connection, including pending invitations and link status.  ### How the tree is built  It starts from every customer the Google user behind the connection can access directly and walks each tree to any depth with `customer_client`. It then reads each manager's own client links, so every client carries its direct parent, the `managerLinkId` and the link status.  - Invitations a manager sent that the client has not accepted yet appear as clients with `linkStatus: PENDING` (Google returns no name or currency for them). - Refused, canceled and ended links are history and are omitted. - A directly accessible account that is also nested in another tree appears only once, inside that tree.  ### Response fields  - `managerLinks` (on a root): the managers linked to that account, including invitations it can still accept with PATCH /v1/ads/accounts/manager-links. - `directCustomers`: every account the Google user accesses directly (the ones this connection can accept or decline invitations for) with their pending invitations, including accounts that are also nested in a tree. - `unavailable`: customers Google refuses to read (for example a cancelled account), with Google's reason, instead of failing the call. - `truncated`: true when more exist than the limit. Up to 50 roots and 50 managers per root are read. - `cachedAt` and `stale`: the response is cached for 10 minutes per connection.  When the connection is scoped to specific ad accounts, client accounts outside that scope are hidden (managers stay visible).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Google ads SocialAccount id.
$ad_account_id = 'ad_account_id_example'; // string | Only return the tree rooted at this customer id (digits only). It must be an account the Google user accesses directly. Omit to list every tree.
$customer_id = 'customer_id_example'; // string | Alias of adAccountId, kept for consistency with the other Google Ads account endpoints.

try {
    $result = $apiInstance->getAdAccountHierarchy($account_id, $ad_account_id, $customer_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->getAdAccountHierarchy: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Google ads SocialAccount id. | |
| **ad_account_id** | **string**| Only return the tree rooted at this customer id (digits only). It must be an account the Google user accesses directly. Omit to list every tree. | [optional] |
| **customer_id** | **string**| Alias of adAccountId, kept for consistency with the other Google Ads account endpoints. | [optional] |

### Return type

[**\Zernio\Model\GetAdAccountHierarchy200Response**](../Model/GetAdAccountHierarchy200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAdAccountLiveEntities()`

```php
getAdAccountLiveEntities($account_id, $ad_account_id, $status, $level, $limit, $after): \Zernio\Model\GetAdAccountLiveEntities200Response
```

Read an ad account's campaigns and ad sets live

Reads an ad account's campaigns and ad sets straight from Meta, TikTok or Pinterest, so checks like budget limits see current values.  It reads one Meta ad account, TikTok advertiser or Pinterest ad account **live from the platform**, so it is cheap enough to run before every write. For example, a per-ad-account spend ceiling that must see the current daily / lifetime budget rather than the synced copy.  - Meta: a single Graph call per request (the account's `/campaigns` and `/adsets` edges, filtered by `effective_status`). - TikTok: one `campaign/get` and one `adgroup/get` page (TikTok ad groups are returned as `adSets`). - Pinterest: one page of the ad account's `/campaigns` and `/ad_groups` (Pinterest ad groups are returned as `adSets`), plus the ad account for its currency.  Other platforms answer 501 rather than serving synced data.  ### Live vs synced  GET /v1/ads/campaigns and GET /v1/ads/ad-sets serve Zernio's synced store, refreshed by background sync (typically 15 to 60 minutes behind Meta). Their `live=true` re-reads only the on/off switches of at most 20 objects.  This endpoint returns what Meta reports at `readAt`, for every matching campaign and ad set, and stores nothing.  ### Budgets  Budgets and bid amounts are in whole units of `currency`, the same units as the synced rows (Meta's minor units and Pinterest's micro-currency units are converted; TikTok already reports whole units).  A campaign with a campaign budget (Meta Advantage+ campaign budget, TikTok or Pinterest campaign budget optimization) carries `budget`; otherwise each ad set carries its own.  ### Paging  Each level returns at most `limit` rows. When more match, `paging.<level>.after` is a cursor: pass it back as `after` together with `level` to read the next page of that level only.  TikTok pages by number, so a TikTok cursor must be sent with the same `limit` that produced it (another `limit` is a 400).  Pinterest returns at most 250 rows per page, so a `limit` above 250 returns 250 and a cursor for the rest.  ### TikTok specifics  `status` maps to TikTok's `primary_status` filter, which takes one value:  - ACTIVE = delivering (`STATUS_DELIVERY_OK`) - PAUSED = switched off (`STATUS_DISABLE`) - DELETED = `STATUS_DELETE` - omitted = every status except deleted (`STATUS_NOT_DELETE`, which includes enabled entities that are not delivering, such as an ad group in review)  Several values, or IN_PROCESS, WITH_ISSUES, CAMPAIGN_PAUSED and ARCHIVED, are a 400.  Response fields on TikTok:  - `budgetRemaining` and `spendCap` are always null (TikTok reports neither). - Campaign `bidStrategy` is null (TikTok bids per ad group). - Ad set `bidStrategy` is normalized to the Meta vocabulary like GET /v1/ads. - `promotedObject` is `{ pixelId, customEventType, applicationId, customConversionId }` (the keys TikTok has set, as POST /v1/ads/create takes them). - `targeting` holds TikTok's targeting fields verbatim.  ### Pinterest specifics  `status` maps to Pinterest's `entity_statuses` filter: ACTIVE, PAUSED and ARCHIVED, several allowed. Omitted, it reads ACTIVE and PAUSED. IN_PROCESS, WITH_ISSUES, CAMPAIGN_PAUSED and DELETED are a 400.  Response fields on Pinterest:  - `platformCampaignStatus` / `platformAdSetStatus` are Pinterest's `summary_status` (RUNNING, PAUSED, NOT_STARTED, COMPLETED, ADVERTISER_DISABLED, ARCHIVED...); `configuredStatus` is its `status` (ACTIVE, PAUSED, ARCHIVED). - `status` (Zernio) follows `summary_status` when the entity no longer delivers: COMPLETED = completed, ADVERTISER_DISABLED = paused, ARCHIVED = cancelled; otherwise it follows `configuredStatus`. - Campaign `budget` is set only under campaign budget optimization (`daily_spend_cap`, else `lifetime_spend_cap`). Without it, that cap is a spending limit returned as `spendCap`, and each ad set carries its own `budget` (`budget_in_micro_currency` with `budget_type`). - Campaign `schedule` holds the campaign's own start and end dates. - `budgetRemaining`, campaign `bidStrategy` and `promotedObject` are always null. - Ad set `bidStrategy` is `bid_strategy_type` normalized to the Meta vocabulary (AUTOMATIC_BID = LOWEST_COST_WITHOUT_CAP, MAX_BID = LOWEST_COST_WITH_BID_CAP, TARGET_AVG = COST_CAP); `optimizationGoal` is the conversion event the ad group optimizes for; `targeting` is `targeting_spec` verbatim.  ### Errors  A failed platform read is an error, never an empty list: 401 `reconnect_required` when the platform rejects the connection's token, 429 on its rate limit, and `platform_api_error` with the platform's own message and payload otherwise (its 4xx status, or 502).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio SocialAccount id (posting or ads variant) used to resolve the platform token.
$ad_account_id = 'ad_account_id_example'; // string | Meta ad account id (act_<n>), TikTok advertiser id (digits) or Pinterest ad account id (digits).
$status = ACTIVE; // string | Comma-separated Meta `effective_status` values to keep: ACTIVE, PAUSED, IN_PROCESS, WITH_ISSUES, DELETED, ARCHIVED, and CAMPAIGN_PAUSED (ad sets only; the campaigns level ignores it). Defaults to every status except DELETED and ARCHIVED. An unknown value is a 400.  TikTok takes a single value: ACTIVE, PAUSED or DELETED. Pinterest takes ACTIVE, PAUSED and ARCHIVED (see the description).
$level = 'level_example'; // string | Read only one level. Required with `after`. Both levels are read when omitted.
$limit = 200; // int | Maximum rows per level in this response.
$after = 'after_example'; // string | Cursor from `paging.campaigns.after` or `paging.adSets.after` of a previous response. Requires `level` (and on TikTok the same `limit`).

try {
    $result = $apiInstance->getAdAccountLiveEntities($account_id, $ad_account_id, $status, $level, $limit, $after);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->getAdAccountLiveEntities: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio SocialAccount id (posting or ads variant) used to resolve the platform token. | |
| **ad_account_id** | **string**| Meta ad account id (act_&lt;n&gt;), TikTok advertiser id (digits) or Pinterest ad account id (digits). | |
| **status** | **string**| Comma-separated Meta &#x60;effective_status&#x60; values to keep: ACTIVE, PAUSED, IN_PROCESS, WITH_ISSUES, DELETED, ARCHIVED, and CAMPAIGN_PAUSED (ad sets only; the campaigns level ignores it). Defaults to every status except DELETED and ARCHIVED. An unknown value is a 400.  TikTok takes a single value: ACTIVE, PAUSED or DELETED. Pinterest takes ACTIVE, PAUSED and ARCHIVED (see the description). | [optional] |
| **level** | **string**| Read only one level. Required with &#x60;after&#x60;. Both levels are read when omitted. | [optional] |
| **limit** | **int**| Maximum rows per level in this response. | [optional] [default to 200] |
| **after** | **string**| Cursor from &#x60;paging.campaigns.after&#x60; or &#x60;paging.adSets.after&#x60; of a previous response. Requires &#x60;level&#x60; (and on TikTok the same &#x60;limit&#x60;). | [optional] |

### Return type

[**\Zernio\Model\GetAdAccountLiveEntities200Response**](../Model/GetAdAccountLiveEntities200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAdBudget()`

```php
getAdBudget($enrollment_id, $account_id, $profile_id, $status, $limit, $cursor): \Zernio\Model\GetAdBudget200Response
```

Get the ad budget of ad accounts by Zernio

Your balance seen from ads: what ad accounts by Zernio spent today and this month, the Zernio fee, the days of spend the balance still covers, and each account with where it stands.  This is how to follow an account you opened with `POST /v1/connect/{platform}/zernio-managed`: poll it until the account's `state` is `open` (its `accountId` is then set), reading `waitingFor` and `message` while it is `requested`.  `accounts` lists only accounts in profiles you can see; the totals are the workspace's. A workspace with no billing set up yet answers `state: not_enrolled` with no accounts.  Answers 404 unless ad accounts by Zernio are enabled for your workspace. Needs a full-access key or a signed-in session (a profile-scoped key answers 403), and the workspace's owner, an admin or a billing admin.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$enrollment_id = 'enrollment_id_example'; // string | Only accounts belonging to this business (enrollmentId).
$account_id = 'account_id_example'; // string | Only this account (matches managedAdAccountId or the connected ads accountId).
$profile_id = 'profile_id_example'; // string | Only accounts in this profile.
$status = new \Zernio\Model\\Zernio\Model\ManagedAdAccountStatus(); // \Zernio\Model\ManagedAdAccountStatus | Only accounts with this lifecycle status.
$limit = 50; // int
$cursor = 'cursor_example'; // string | Opaque cursor from the previous response's pagination.nextCursor.

try {
    $result = $apiInstance->getAdBudget($enrollment_id, $account_id, $profile_id, $status, $limit, $cursor);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->getAdBudget: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **enrollment_id** | **string**| Only accounts belonging to this business (enrollmentId). | [optional] |
| **account_id** | **string**| Only this account (matches managedAdAccountId or the connected ads accountId). | [optional] |
| **profile_id** | **string**| Only accounts in this profile. | [optional] |
| **status** | [**\Zernio\Model\ManagedAdAccountStatus**](../Model/.md)| Only accounts with this lifecycle status. | [optional] |
| **limit** | **int**|  | [optional] [default to 50] |
| **cursor** | **string**| Opaque cursor from the previous response&#39;s pagination.nextCursor. | [optional] |

### Return type

[**\Zernio\Model\GetAdBudget200Response**](../Model/GetAdBudget200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAdComments()`

```php
getAdComments($ad_id, $placement, $limit, $since, $until, $cursor): \Zernio\Model\GetAdComments200Response
```

List comments on an ad

Lists the comments on an ad's post, including dark posts that never ran organically, so you can moderate ad engagement.  Useful for moderating or analyzing engagement on dark posts (ad creatives that never went live organically). The regular GET /v1/inbox/comments/{postId} endpoint cannot serve these because dark posts are not in Zernio's post database.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing. Response shape matches GET /v1/inbox/comments/{postId}.  ### Ad identifiers  The `{adId}` path segment accepts any identifier dialect Zernio indexes for the ad, so the caller doesn't need a translation step:  - Zernio internal `_id` (24-char hex) - The numeric `platformAdId` (the value shipped in `comment.received` webhooks as `comment.ad.id`) - The creative's `effective_object_story_id` / `effective_instagram_media_id`  ### Meta (Facebook and Instagram)  An ad that runs on both Facebook feed and Instagram feed has two separate underlying posts with separate comment threads (the creative's effective_object_story_id and effective_instagram_media_id).  Use the `placement` query param to pick one. With no param the Instagram side is returned when it exists, otherwise Facebook. The identifiers are read from the ad record (persisted during sync) with a Marketing-API fallback for ads that predate the field.  #### Placement variants  Comments can land on extra posts Meta creates for placement variants, which the creative does not report. These are read too, merged newest first:  - Instagram: every media a `comment.received` for this ad arrived on. - Facebook: every dark post matched to this ad by its copy.  With more than one post, `pagination.cursor` is a Zernio cursor covering all of them: pass it back unchanged.  #### Instagram account requirement  For Instagram-placed comments, the Instagram account that runs the ad must be connected to Zernio, because those comments are read through that account's token.  If no connected Instagram account on the profile can read the ad's media, the call returns ads_connection_required. The Facebook side, if any, is still readable via ?placement=facebook.  ### TikTok  TikTok uses the connected TikTok Ads advertiser token and supports both paid video ads and Spark Ads. `placement` is Meta-only and returns a 400 for TikTok.  #### Date window and pagination  `since` and `until` select a date window of at most 30 days; the default is the last 30 days.  TikTok searches by ad group, so Zernio filters each page to this ad. A page can be empty while `pagination.hasMore` is true. Reuse `pagination.cursor` with the same `limit`; the cursor retains the date window.  For Smart+ ads TikTok does not report which ad a comment came from, so Zernio matches by the ad's video item. A Smart+ ad without a video item ID returns every Smart+ comment of its ad group.  #### Lookups  Listing needs no identity or video item ID. `meta.tiktokItemId: null` does not prevent listing.  When the ad group is stored, each page makes one comment-list call and no ad-detail lookup, including for external ads that TikTok no longer returns from ad details. If the ad group is missing, Zernio fetches ad details:  - 404 ad_not_found: details are unavailable - 400 ad_not_commentable: no ad group  #### Replies and moderation flags  TikTok returns replies as separate comments with `parentId`; nested reply fetching is not supported.  - `canReply`: requires a first-level comment, comment-management permission, a video item ID and a supported TT_USER or CUSTOMIZED_USER identity. - `canDelete`: requires TikTok's own-comment deletion capability, a video item ID and a supported identity. - `canHide`: true, because visibility changes need only advertiser and comment IDs. - `canLike`: false.  `canReply` and `canDelete` are both false when identity or item is unknown. Listing uses stored and comment-specific fields without fetching identity. A direct reply or delete request can lazily resolve missing fields and succeed even after a false flag.  Use the ad comment reply, hide and delete operations below to moderate TikTok comments.  ### LinkedIn  Comments are read from the post the ad promotes (the creative's post URN, stored during sync), through a connected LinkedIn account: the Company Page behind any of your team's ads connections to the ad account first, then a connected personal profile.  Each comment's `from` carries the commenter's `name`, `headline` and `profileUrl`.  - 400 `ad_not_commentable`: LinkedIn did not return the ad's post (common on paused or older ads). - 422 `linked_account_required`: no connected LinkedIn account stands behind the ads connection. - 403 `ad_not_commentable`: no connected account can read the post. A Company Page reads its own posts only, so a Thought Leader ad (a post written by a person) needs that person's LinkedIn profile connected.  `meta.postUrn` and `meta.linkedinAccountId` can be passed to /v1/inbox/comments/{postId} to reply or delete. `placement`, `since` and `until` do not apply.  ### Other platforms  Other platforms return feature_not_available.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$ad_id = 'ad_id_example'; // string | Internal Zernio ad ID or indexed platform ad/post ID.
$placement = 'placement_example'; // string | Which side of the ad to return comments for. Omit to default to the Instagram side when present, else Facebook. Returns ad_not_commentable if the ad has no such placement.
$limit = 25; // int
$since = 'since_example'; // string | TikTok-only start date, as YYYY-MM-DD or an ISO 8601 date-time with Z or an offset (its UTC date is used). Defaults to 30 days before until. Maximum window is 30 days. Other ads ignore it.
$until = 'until_example'; // string | TikTok-only end date, as YYYY-MM-DD or an ISO 8601 date-time with Z or an offset (its UTC date is used). Defaults to today in UTC. Other ads ignore it.
$cursor = 'cursor_example'; // string | Pagination cursor from a previous response.

try {
    $result = $apiInstance->getAdComments($ad_id, $placement, $limit, $since, $until, $cursor);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->getAdComments: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **ad_id** | **string**| Internal Zernio ad ID or indexed platform ad/post ID. | |
| **placement** | **string**| Which side of the ad to return comments for. Omit to default to the Instagram side when present, else Facebook. Returns ad_not_commentable if the ad has no such placement. | [optional] |
| **limit** | **int**|  | [optional] [default to 25] |
| **since** | **string**| TikTok-only start date, as YYYY-MM-DD or an ISO 8601 date-time with Z or an offset (its UTC date is used). Defaults to 30 days before until. Maximum window is 30 days. Other ads ignore it. | [optional] |
| **until** | **string**| TikTok-only end date, as YYYY-MM-DD or an ISO 8601 date-time with Z or an offset (its UTC date is used). Defaults to today in UTC. Other ads ignore it. | [optional] |
| **cursor** | **string**| Pagination cursor from a previous response. | [optional] |

### Return type

[**\Zernio\Model\GetAdComments200Response**](../Model/GetAdComments200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAdNegativeKeywordList()`

```php
getAdNegativeKeywordList($list_id, $account_id, $ad_account_id, $customer_id, $platform): \Zernio\Model\GetAdNegativeKeywordList200Response
```

Get a negative keyword list

Shows one shared Google Ads negative keyword list with all of its keywords.  Google Ads shared negative keyword lists (shared_set type NEGATIVE_KEYWORDS). Reads are cached for 10 minutes; quota exhaustion may return the last successful result for up to 7 days with stale=true. Customer selection is limited to this connection and its account scope. Includes the keywords and their criterion ids.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$list_id = 'list_id_example'; // string
$account_id = 'account_id_example'; // string
$ad_account_id = 'ad_account_id_example'; // string
$customer_id = 'customer_id_example'; // string
$platform = 'platform_example'; // string

try {
    $result = $apiInstance->getAdNegativeKeywordList($list_id, $account_id, $ad_account_id, $customer_id, $platform);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->getAdNegativeKeywordList: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **list_id** | **string**|  | |
| **account_id** | **string**|  | |
| **ad_account_id** | **string**|  | [optional] |
| **customer_id** | **string**|  | [optional] |
| **platform** | **string**|  | [optional] |

### Return type

[**\Zernio\Model\GetAdNegativeKeywordList200Response**](../Model/GetAdNegativeKeywordList200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAdSpendStatement()`

```php
getAdSpendStatement($from, $to, $currency, $enrollment_id, $account_id, $limit, $cursor): \Zernio\Model\GetAdSpendStatement200Response
```

Get the ad spend statement

What ad accounts by Zernio charged to your balance over `[from, to)`, media spend and the Zernio fee itemized apart, per account and per day.  Non-USD accounts (`EUR`, `GBP`) settle against your USD balance at 0% pass-through using the daily European Central Bank (ECB) reference rate locked on each day's first charge, and include `accountCurrency`, `nativeSpendCents`, `fxRate`, and `fxRateDate`.  A day is `final` once the networks' late reporting is in; until then a true-up may still adjust it. Not a tax invoice: VAT was invoiced on the top-ups that funded the balance.  With `currency: usd`, `owedCents` and `owedExplanation` say what the balance owes now.  Answers 404 unless ad accounts by Zernio are enabled for your workspace. Needs usage-based billing (403 `feature_not_available` otherwise), and a full-access key or a signed-in session (a profile-scoped key answers 403) of the workspace's owner, an admin or a billing admin.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$from = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Start, included (ISO 8601).
$to = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | End, excluded (ISO 8601). After `from`.
$currency = 'usd'; // string
$enrollment_id = 'enrollment_id_example'; // string | Only charges for accounts belonging to this business (enrollmentId).
$account_id = 'account_id_example'; // string | Only charges for this account (matches managedAdAccountId or the connected ads accountId).
$limit = 50; // int
$cursor = 'cursor_example'; // string | Opaque cursor from the previous response's pagination.nextCursor.

try {
    $result = $apiInstance->getAdSpendStatement($from, $to, $currency, $enrollment_id, $account_id, $limit, $cursor);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->getAdSpendStatement: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **from** | **\DateTime**| Start, included (ISO 8601). | |
| **to** | **\DateTime**| End, excluded (ISO 8601). After &#x60;from&#x60;. | |
| **currency** | **string**|  | [optional] [default to &#39;usd&#39;] |
| **enrollment_id** | **string**| Only charges for accounts belonging to this business (enrollmentId). | [optional] |
| **account_id** | **string**| Only charges for this account (matches managedAdAccountId or the connected ads accountId). | [optional] |
| **limit** | **int**|  | [optional] [default to 50] |
| **cursor** | **string**| Opaque cursor from the previous response&#39;s pagination.nextCursor. | [optional] |

### Return type

[**\Zernio\Model\GetAdSpendStatement200Response**](../Model/GetAdSpendStatement200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAdsActivityLog()`

```php
getAdsActivityLog($account_id, $ad_account_id, $since, $until, $object_id, $limit, $after): \Zernio\Model\GetAdsActivityLog200Response
```

Ad account change / audit log

Shows who changed what in an ad account and when, as an audit log of edits to campaigns, ad sets and ads.  ### Google  Reads the customer's `change_event` history, newest first. `adAccountId` is the numeric customer id.  Google keeps 30 days of it, counted to the hour, so `since` defaults to 28 days ago on the account's clock, the oldest whole day always inside them, and an older `since` returns 400. `until` defaults to today.  Each change is mapped onto the Meta row shape:  - `event_type` = resource_change_operation (CREATE, UPDATE, REMOVE) - `event_time` = change_date_time - `actor_name` = user_email - `object_type` = change_resource_type - `object_id` = the last numeric id of `object_resource_name` - `application_name` = client_type - `changed_fields` (array) - `extra_data` = a JSON string `{ old, new }` with Google's old and new resource  #### Pagination  Pass `paging.after` back as `after` for the next page; it is null when nothing older is left.  A page never splits a change batch (the changes of one request share an `event_time`). So a page can hold fewer rows than `limit` while more follow, or more when one batch is larger than `limit`.  ### Meta  Account-level audit log from Meta's `/act_X/activities`: who changed what and when (creates, edits, status flips, budget changes...). Includes Meta's translated event names and the structured before/after in `extra_data`. Rows are returned verbatim.  Meta has no server-side per-object filter on this edge, so `objectId` filters the returned page client-side. Combine it with paging to walk history for one campaign/ad set/ad.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token.
$ad_account_id = 'ad_account_id_example'; // string | Meta ad account id (act_<n>), or the Google customer id (digits only).
$since = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Start of range (YYYY-MM-DD). Google: at most 28 days ago, the default.
$until = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | End of range (YYYY-MM-DD).
$object_id = 'object_id_example'; // string | Client-side filter to one object id (campaign, ad set / ad group or ad).
$limit = 50; // int | Rows per page
$after = 'after_example'; // string | Cursor from paging.after of the previous page.

try {
    $result = $apiInstance->getAdsActivityLog($account_id, $ad_account_id, $since, $until, $object_id, $limit, $after);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->getAdsActivityLog: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token. | |
| **ad_account_id** | **string**| Meta ad account id (act_&lt;n&gt;), or the Google customer id (digits only). | |
| **since** | **\DateTime**| Start of range (YYYY-MM-DD). Google: at most 28 days ago, the default. | [optional] |
| **until** | **\DateTime**| End of range (YYYY-MM-DD). | [optional] |
| **object_id** | **string**| Client-side filter to one object id (campaign, ad set / ad group or ad). | [optional] |
| **limit** | **int**| Rows per page | [optional] [default to 50] |
| **after** | **string**| Cursor from paging.after of the previous page. | [optional] |

### Return type

[**\Zernio\Model\GetAdsActivityLog200Response**](../Model/GetAdsActivityLog200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getDsaDefaults()`

```php
getDsaDefaults($account_id, $ad_account_id): \Zernio\Model\GetDsaDefaults200Response
```

Get ad account DSA defaults

Shows the default EU DSA beneficiary and payor set on a Meta ad account.  Returns the default DSA beneficiary and payor currently set on a Meta ad account, whether they were set via `PATCH /v1/ads/accounts` or in Meta Ads Manager. Fields are omitted when no default is configured. Meta accounts only.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Account ID (metaads, or a facebook/instagram posting account)
$ad_account_id = 'ad_account_id_example'; // string | Meta ad account ID (act_...)

try {
    $result = $apiInstance->getDsaDefaults($account_id, $ad_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->getDsaDefaults: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Account ID (metaads, or a facebook/instagram posting account) | |
| **ad_account_id** | **string**| Meta ad account ID (act_...) | |

### Return type

[**\Zernio\Model\GetDsaDefaults200Response**](../Model/GetDsaDefaults200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getDsaRecommendations()`

```php
getDsaRecommendations($account_id, $ad_account_id): \Zernio\Model\GetDsaRecommendations200Response
```

Get DSA recommendations

Suggests beneficiary and payor names for a Meta ad account's EU DSA disclosures, for your user to pick from.  Returns Meta's suggested beneficiary/payor names for an ad account, derived by Meta from the account's recent activity. Useful for prefilling `dsaBeneficiary`/`dsaPayor` inputs, or the defaults sent to `PATCH /v1/ads/accounts`, in your own UI.  Meta returns a single flat list. Entries are not labeled as beneficiary or payor, and since these are legal disclosures Zernio never applies them automatically: let your user pick the right entity. The list may be empty for accounts with little activity. Meta accounts only.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Account ID (metaads, or a facebook/instagram posting account)
$ad_account_id = 'ad_account_id_example'; // string | Meta ad account ID (act_...)

try {
    $result = $apiInstance->getDsaRecommendations($account_id, $ad_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->getDsaRecommendations: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Account ID (metaads, or a facebook/instagram posting account) | |
| **ad_account_id** | **string**| Meta ad account ID (act_...) | |

### Return type

[**\Zernio\Model\GetDsaRecommendations200Response**](../Model/GetDsaRecommendations200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getIosFourteenCampaignLimits()`

```php
getIosFourteenCampaignLimits($account_id, $ad_account_id, $application_id): \Zernio\Model\GetIosFourteenCampaignLimits200Response
```

Get iOS 14 campaign limits

Shows Meta's iOS 14 campaign limits for an app on an ad account (it does not confirm the app is set up for iOS promotion).  applicationId is sent as Meta app_id. This read does not establish that the application is configured for iOS promotion.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio Meta Ads or Facebook SocialAccount ID.
$ad_account_id = 'ad_account_id_example'; // string | Meta ad account ID including the act_ prefix.
$application_id = 'application_id_example'; // string | Meta application ID from advertisable-applications.

try {
    $result = $apiInstance->getIosFourteenCampaignLimits($account_id, $ad_account_id, $application_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->getIosFourteenCampaignLimits: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio Meta Ads or Facebook SocialAccount ID. | |
| **ad_account_id** | **string**| Meta ad account ID including the act_ prefix. | |
| **application_id** | **string**| Meta application ID from advertisable-applications. | |

### Return type

[**\Zernio\Model\GetIosFourteenCampaignLimits200Response**](../Model/GetIosFourteenCampaignLimits200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getManagedAdAccountPage()`

```php
getManagedAdAccountPage($platform, $managed_ad_account_id): \Zernio\Model\GetManagedAdAccountPage200Response
```

Get the Page step of a Meta ad account by Zernio

The Facebook Page step of a Meta ad account by Zernio: where it stands (`pageConnection`), the Pages connected in the profile it may run as (`candidates`), and the one Zernio would pick (`suggestedPageId`).  Answers 404 unless ad accounts by Zernio are enabled for the account's workspace, and for an account you cannot reach. Needs an owner or billing admin of that workspace with access to every profile, through a full-access key or a signed-in session.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$platform = 'platform_example'; // string
$managed_ad_account_id = 'managed_ad_account_id_example'; // string | The ad account by Zernio's id (`account.id` of the open call).

try {
    $result = $apiInstance->getManagedAdAccountPage($platform, $managed_ad_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->getManagedAdAccountPage: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **platform** | **string**|  | |
| **managed_ad_account_id** | **string**| The ad account by Zernio&#39;s id (&#x60;account.id&#x60; of the open call). | |

### Return type

[**\Zernio\Model\GetManagedAdAccountPage200Response**](../Model/GetManagedAdAccountPage200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getManagedAdsCapabilities()`

```php
getManagedAdsCapabilities(): \Zernio\Model\GetManagedAdsCapabilities200Response
```

What ad accounts by Zernio cannot run

What an ad account by Zernio refuses before anything is sent, so an ad builder can grey it out.  It covers the special ad categories that need the advertiser's own verification (credit, financial products, gambling, social issues, elections, politics), targeting Singapore or Taiwan (or a region that includes them, such as Asia), reservation buying, and Merchant Center through your own account. Each comes with the sentence to show.  Answers 404 unless ad accounts by Zernio are enabled for your workspace.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->getManagedAdsCapabilities();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->getManagedAdsCapabilities: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Zernio\Model\GetManagedAdsCapabilities200Response**](../Model/GetManagedAdsCapabilities200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getManagedAdsEnrollment()`

```php
getManagedAdsEnrollment($enrollment_id, $account_id, $profile_id, $status, $limit, $cursor): \Zernio\Model\GetManagedAdsEnrollment200Response
```

Get the application for ad accounts by Zernio

The workspace's application for ad accounts by Zernio (Zernio-managed ad accounts, paid from your balance), what Google's advertiser verification still asks for on its Google accounts, and the billing address to suggest as the registered address.  - `enrollment`: the workspace's main business (the latest approved, else the one in review, else the latest). Null until the workspace applies (`POST /v1/ads/managed/enrollment`). - `enrollments`: every business of the workspace, newest first. - `googleVerifications`: one entry per Google ad account by Zernio. `display: documents_needed` lists the documents to upload (`needs`) before `deadline`; upload them with `POST /v1/ads/managed/enrollment/document`, then attach them with `PATCH /v1/ads/managed/enrollment`. `display: verify_with_google`: once Zernio shares Google's verification link (usually for an individual), verify at `link` before `deadline`. - `googleVerifications[].missingDetails`: what the application still lacks for Google to verify the business. Send it with `PATCH /v1/ads/managed/enrollment`.  Answers 404 unless ad accounts by Zernio are enabled for your workspace. Needs a full-access key or a signed-in session (a profile-scoped key answers 403), and the workspace's owner, an admin or a billing admin.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$enrollment_id = 'enrollment_id_example'; // string | Only this business (enrollmentId).
$account_id = 'account_id_example'; // string | Only the business owning this account (matches managedAdAccountId or the connected ads accountId).
$profile_id = 'profile_id_example'; // string | Only businesses linked to this profile.
$status = 'status_example'; // string | Only businesses with this application status.
$limit = 50; // int
$cursor = 'cursor_example'; // string | Opaque cursor from the previous response's pagination.nextCursor.

try {
    $result = $apiInstance->getManagedAdsEnrollment($enrollment_id, $account_id, $profile_id, $status, $limit, $cursor);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->getManagedAdsEnrollment: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **enrollment_id** | **string**| Only this business (enrollmentId). | [optional] |
| **account_id** | **string**| Only the business owning this account (matches managedAdAccountId or the connected ads accountId). | [optional] |
| **profile_id** | **string**| Only businesses linked to this profile. | [optional] |
| **status** | **string**| Only businesses with this application status. | [optional] |
| **limit** | **int**|  | [optional] [default to 50] |
| **cursor** | **string**| Opaque cursor from the previous response&#39;s pagination.nextCursor. | [optional] |

### Return type

[**\Zernio\Model\GetManagedAdsEnrollment200Response**](../Model/GetManagedAdsEnrollment200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getManagedAppAuthorization()`

```php
getManagedAppAuthorization($account_id, $app_id): \Zernio\Model\GetManagedAppAuthorization200Response
```

Check a Meta app's authorization of an ad account by Zernio

Whether your Meta app lists this ad account by Zernio under \"Authorized ad account IDs\", which Meta requires before the app's ads can run from it.  When `ready` is false, `steps` and `settingsUrl` say how to add it: only an admin of the app can, in Meta for Developers (Meta has no API for it). A yes is kept for 10 minutes.  ### Errors  - 400 `invalid_field_value` on `accountId`: not an ad account by Zernio. Your own ad accounts are authorized in your app as usual. - 503 `temporarily_unavailable`: Meta did not answer. Try again in a minute.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ads account id of the Meta ad account by Zernio.
$app_id = 'app_id_example'; // string | The numeric Meta app id.

try {
    $result = $apiInstance->getManagedAppAuthorization($account_id, $app_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->getManagedAppAuthorization: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ads account id of the Meta ad account by Zernio. | |
| **app_id** | **string**| The numeric Meta app id. | |

### Return type

[**\Zernio\Model\GetManagedAppAuthorization200Response**](../Model/GetManagedAppAuthorization200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getManagedMerchantCenter()`

```php
getManagedMerchantCenter($platform, $managed_ad_account_id): \Zernio\Model\GetManagedMerchantCenter200Response
```

Get the Merchant Center of a Google ad account by Zernio

The Merchant Center Zernio set up for a Google ad account by Zernio: what is left to do (verify the website) and where its products come from. `merchantCenter` is null until it is started.  Answers 404 unless ad accounts by Zernio are enabled for the account's workspace, and for an account you cannot reach. Needs an owner or billing admin of that workspace with access to every profile, through a full-access key or a signed-in session.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$platform = 'platform_example'; // string
$managed_ad_account_id = 'managed_ad_account_id_example'; // string | The ad account by Zernio's id.

try {
    $result = $apiInstance->getManagedMerchantCenter($platform, $managed_ad_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->getManagedMerchantCenter: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **platform** | **string**|  | |
| **managed_ad_account_id** | **string**| The ad account by Zernio&#39;s id. | |

### Return type

[**\Zernio\Model\GetManagedMerchantCenter200Response**](../Model/GetManagedMerchantCenter200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getValueRuleSet()`

```php
getValueRuleSet($value_rule_set_id, $account_id): \Zernio\Model\GetValueRuleSet200Response
```

Read a value rule set

Shows one Meta value rule set with all its rules and criteria, the first step before editing it.  Reads one value rule set including every nested rule id and criterion id. This is step one of any edit: `PUT` is a full replace, so you need the ids before you can keep the objects you are not changing.  Meta's own read returns `GENDER` values lowercase (`\"male\"`) while writes require `\"MALE\"`. Values are passed through untouched, so never case-compare a stored rule against a fetched one.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$value_rule_set_id = 'value_rule_set_id_example'; // string | Platform value rule set id.
$account_id = 'account_id_example'; // string | Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token.

try {
    $result = $apiInstance->getValueRuleSet($value_rule_set_id, $account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->getValueRuleSet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **value_rule_set_id** | **string**| Platform value rule set id. | |
| **account_id** | **string**| Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token. | |

### Return type

[**\Zernio\Model\GetValueRuleSet200Response**](../Model/GetValueRuleSet200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hideAdComment()`

```php
hideAdComment($ad_id, $comment_id, $hide_ad_comment_request, $since, $until): \Zernio\Model\HideAdComment200Response
```

Hide or unhide an ad comment

Hide or restore a TikTok ad comment. Send hidden=true to hide it or hidden=false to make it public again.  Identity and video item ID are not required; no identity lookup is performed.  Requires Ads access. The ad is resolved within the caller's accessible profiles.  ### Comment lookup  Before moderation, Zernio verifies that the comment belongs to this ad using TikTok's ad-group comment listing.  - The default search window is the last 30 days. - Use since/until for older comments, with at most 30 days between the dates. - Lookups scan at most 2,000 ad-group comments; narrow the date window if exceeded.  ### Meta  Meta returns 501 feature_not_available with guidance to use the existing inbox comment endpoints and the account/post IDs from GET /v1/ads/{adId}/comments.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$ad_id = 'ad_id_example'; // string | Internal Zernio ad ID or indexed platform ad ID.
$comment_id = 'comment_id_example'; // string | TikTok comment ID from the ad comment listing. A Meta comment ID (post_comment) answers 501 with the inbox comment endpoints to use.
$hide_ad_comment_request = {"hidden":true}; // \Zernio\Model\HideAdCommentRequest
$since = 'since_example'; // string | Start date of the comment lookup window, as YYYY-MM-DD or an ISO 8601 date-time with Z or an offset (its UTC date is used). Defaults to 30 days before until.
$until = 'until_example'; // string | End date of the comment lookup window, as YYYY-MM-DD or an ISO 8601 date-time with Z or an offset (its UTC date is used). Defaults to today in UTC.

try {
    $result = $apiInstance->hideAdComment($ad_id, $comment_id, $hide_ad_comment_request, $since, $until);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->hideAdComment: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **ad_id** | **string**| Internal Zernio ad ID or indexed platform ad ID. | |
| **comment_id** | **string**| TikTok comment ID from the ad comment listing. A Meta comment ID (post_comment) answers 501 with the inbox comment endpoints to use. | |
| **hide_ad_comment_request** | [**\Zernio\Model\HideAdCommentRequest**](../Model/HideAdCommentRequest.md)|  | |
| **since** | **string**| Start date of the comment lookup window, as YYYY-MM-DD or an ISO 8601 date-time with Z or an offset (its UTC date is used). Defaults to 30 days before until. | [optional] |
| **until** | **string**| End date of the comment lookup window, as YYYY-MM-DD or an ISO 8601 date-time with Z or an offset (its UTC date is used). Defaults to today in UTC. | [optional] |

### Return type

[**\Zernio\Model\HideAdComment200Response**](../Model/HideAdComment200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `inviteAdAccountToManager()`

```php
inviteAdAccountToManager($invite_ad_account_to_manager_request): \Zernio\Model\GoogleAdsManagerLink
```

Invite a client account to a manager

Invites a Google Ads account to be managed by one of your manager accounts; the link stays pending until the client accepts.  Sends a manager-to-client link invitation from `managerCustomerId` to `clientCustomerId` (Google's CustomerClientLinkService).  - The manager must be one the connection's Google user reaches, directly or under another manager (see GET /v1/ads/accounts/hierarchy). - The client can be any Google Ads account.  The link stays `PENDING` until someone with access to the client accepts it in Google Ads or through PATCH on this path.  Not idempotent: Google refuses a second invitation while one is pending. Send `validateOnly: true` to have Google check the request without sending anything.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$invite_ad_account_to_manager_request = new \Zernio\Model\InviteAdAccountToManagerRequest(); // \Zernio\Model\InviteAdAccountToManagerRequest

try {
    $result = $apiInstance->inviteAdAccountToManager($invite_ad_account_to_manager_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->inviteAdAccountToManager: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **invite_ad_account_to_manager_request** | [**\Zernio\Model\InviteAdAccountToManagerRequest**](../Model/InviteAdAccountToManagerRequest.md)|  | |

### Return type

[**\Zernio\Model\GoogleAdsManagerLink**](../Model/GoogleAdsManagerLink.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `inviteAdAccountUser()`

```php
inviteAdAccountUser($invite_ad_account_user_request): \Zernio\Model\GoogleAdsUserAccessInvitationResult
```

Invite a user to an ad account by email

Emails someone an invitation to a Google Ads account with the access role you choose, for example to hand a client account you created under your manager to its owner.  It creates a user access invitation (Google's CustomerUserAccessInvitationService) on `adAccountId`. The recipient accepts from the email, possibly with another Google account.  ### Access needed  The connection's Google user needs admin access to that account, directly or through a manager above it. That is the case for an account created with POST /v1/ads/accounts.  ### Multi-party approval  When Google requires multi-party approval, nothing is sent until a second admin of the account approves the request in Google Ads.  The response then has `status: PENDING_APPROVAL` and a `multiPartyAuthReviewId` instead of an `invitationId`. DELETE /v1/ads/accounts/user-invitations/pending-approvals withdraws it.  ### Retries and validation  Not idempotent: Google refuses a second invitation while the email has one pending or awaiting approval.  Google has no server-side check for this call. So `validateOnly: true` reads the account's invitations with the same credentials (proving the account is reachable) and fails if the email already has a pending one, without sending anything.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$invite_ad_account_user_request = new \Zernio\Model\InviteAdAccountUserRequest(); // \Zernio\Model\InviteAdAccountUserRequest

try {
    $result = $apiInstance->inviteAdAccountUser($invite_ad_account_user_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->inviteAdAccountUser: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **invite_ad_account_user_request** | [**\Zernio\Model\InviteAdAccountUserRequest**](../Model/InviteAdAccountUserRequest.md)|  | |

### Return type

[**\Zernio\Model\GoogleAdsUserAccessInvitationResult**](../Model/GoogleAdsUserAccessInvitationResult.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `keepManagedAdAccount()`

```php
keepManagedAdAccount($account_id): \Zernio\Model\SetManagedAdAccountMonthlyCap200Response
```

Keep an unused ad account by Zernio

\"Keep this account\": stops Zernio closing an ad account by Zernio that had no campaigns and no spend, after it warned (`closesUnusedAt`, `canKeep`). Works once per account.  ### Errors  - 400 `invalid_field_value` on `accountId`: not an ad account by Zernio. - 409 `invalid_resource_state`: the account was not warned, was kept before, or is closing.  Answers 404 unless ad accounts by Zernio are enabled for the account's workspace.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ads account id of the ad account by Zernio.

try {
    $result = $apiInstance->keepManagedAdAccount($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->keepManagedAdAccount: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ads account id of the ad account by Zernio. | |

### Return type

[**\Zernio\Model\SetManagedAdAccountMonthlyCap200Response**](../Model/SetManagedAdAccountMonthlyCap200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listAccountCallAssets()`

```php
listAccountCallAssets($account_id, $ad_account_id, $customer_id): \Zernio\Model\ListAccountCallAssets200Response
```

List account call assets

Lists the call assets (phone numbers) attached at account level in Google Ads, which can show on ads across all campaigns.  Fresh reads are cached for 10 minutes; exhausted quota may return the last successful read with stale=true. Inherited assets are not included.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$ad_account_id = 'ad_account_id_example'; // string
$customer_id = 'customer_id_example'; // string

try {
    $result = $apiInstance->listAccountCallAssets($account_id, $ad_account_id, $customer_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->listAccountCallAssets: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **ad_account_id** | **string**|  | [optional] |
| **customer_id** | **string**|  | [optional] |

### Return type

[**\Zernio\Model\ListAccountCallAssets200Response**](../Model/ListAccountCallAssets200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listAccountCallouts()`

```php
listAccountCallouts($account_id, $ad_account_id, $customer_id): \Zernio\Model\ListAccountCallouts200Response
```

List account callouts

Lists the callouts attached at account level in Google Ads, which can show on ads across all campaigns.  Fresh reads are cached for 10 minutes; exhausted quota may return the last successful read with stale=true. Inherited assets are not included. Preserves Google RMF C.75 account-level callouts.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$ad_account_id = 'ad_account_id_example'; // string
$customer_id = 'customer_id_example'; // string

try {
    $result = $apiInstance->listAccountCallouts($account_id, $ad_account_id, $customer_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->listAccountCallouts: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **ad_account_id** | **string**|  | [optional] |
| **customer_id** | **string**|  | [optional] |

### Return type

[**\Zernio\Model\ListAccountCallouts200Response**](../Model/ListAccountCallouts200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listAccountSitelinks()`

```php
listAccountSitelinks($account_id, $ad_account_id, $customer_id): \Zernio\Model\ListAccountSitelinks200Response
```

List account sitelinks

Lists the sitelinks attached at account level in Google Ads, which can show on ads across all campaigns.  Fresh reads are cached for 10 minutes; exhausted quota may return the last successful read with stale=true. Inherited assets are not included.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$ad_account_id = 'ad_account_id_example'; // string
$customer_id = 'customer_id_example'; // string

try {
    $result = $apiInstance->listAccountSitelinks($account_id, $ad_account_id, $customer_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->listAccountSitelinks: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **ad_account_id** | **string**|  | [optional] |
| **customer_id** | **string**|  | [optional] |

### Return type

[**\Zernio\Model\ListAccountSitelinks200Response**](../Model/ListAccountSitelinks200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listAccountStructuredSnippets()`

```php
listAccountStructuredSnippets($account_id, $ad_account_id, $customer_id): \Zernio\Model\ListAccountStructuredSnippets200Response
```

List account snippets

Lists the structured snippets attached at account level in Google Ads, which can show on ads across all campaigns.  Fresh reads are cached for 10 minutes; exhausted quota may return the last successful read with stale=true. Inherited assets are not included.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$ad_account_id = 'ad_account_id_example'; // string
$customer_id = 'customer_id_example'; // string

try {
    $result = $apiInstance->listAccountStructuredSnippets($account_id, $ad_account_id, $customer_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->listAccountStructuredSnippets: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **ad_account_id** | **string**|  | [optional] |
| **customer_id** | **string**|  | [optional] |

### Return type

[**\Zernio\Model\ListAccountStructuredSnippets200Response**](../Model/ListAccountStructuredSnippets200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listAdAccountUserInvitationApprovals()`

```php
listAdAccountUserInvitationApprovals($account_id, $ad_account_id): \Zernio\Model\ListAdAccountUserInvitationApprovals200Response
```

List invitations awaiting multi-party approval

Lists the email invitations to a Google Ads account that Google is holding until a second admin approves them.  When Google requires multi-party approval, POST /v1/ads/accounts/user-invitations answers `status: PENDING_APPROVAL` and sends nothing. Those requests are not in GET /v1/ads/accounts/user-invitations.  This reads Google's `multi_party_auth_review` resource for the ones still `PENDING` that target an invitation. Approved, rejected, revoked and expired reviews are not listed.  ### Caching  Results are cached for 10 minutes and dropped on every invite or withdrawal through Zernio. An approval or rejection made in Google Ads can take that long to show.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Google ads SocialAccount id.
$ad_account_id = 'ad_account_id_example'; // string | Google Ads customer id, digits only. Defaults to the connection's selected customer.

try {
    $result = $apiInstance->listAdAccountUserInvitationApprovals($account_id, $ad_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->listAdAccountUserInvitationApprovals: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Google ads SocialAccount id. | |
| **ad_account_id** | **string**| Google Ads customer id, digits only. Defaults to the connection&#39;s selected customer. | [optional] |

### Return type

[**\Zernio\Model\ListAdAccountUserInvitationApprovals200Response**](../Model/ListAdAccountUserInvitationApprovals200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listAdAccountUserInvitations()`

```php
listAdAccountUserInvitations($account_id, $ad_account_id): \Zernio\Model\ListAdAccountUserInvitations200Response
```

List user access invitations

Lists the email invitations to a Google Ads account, with their role and status.  Reads Google's `customer_user_access_invitation` resource for one customer. Listed invitations are:  - `PENDING` - `DECLINED` - `EXPIRED` (Google expires them 20 days after sending)  ### Not listed  - An accepted invitation becomes a user of the account and leaves this list, which can take Google up to 24 hours. - An invitation still waiting for multi-party approval is not listed until a second admin approves it. GET /v1/ads/accounts/user-invitations/pending-approvals lists those.  Results are cached for 10 minutes and dropped on every invite or revoke through Zernio.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Google ads SocialAccount id.
$ad_account_id = 'ad_account_id_example'; // string | Google Ads customer id, digits only. Defaults to the connection's selected customer.

try {
    $result = $apiInstance->listAdAccountUserInvitations($account_id, $ad_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->listAdAccountUserInvitations: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Google ads SocialAccount id. | |
| **ad_account_id** | **string**| Google Ads customer id, digits only. Defaults to the connection&#39;s selected customer. | [optional] |

### Return type

[**\Zernio\Model\ListAdAccountUserInvitations200Response**](../Model/ListAdAccountUserInvitations200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listAdAccountUsers()`

```php
listAdAccountUsers($account_id, $ad_account_id, $business_id): \Zernio\Model\ListAdAccountUsers200Response
```

Ad account users

Lists the people in a business portfolio assigned to a Meta ad account, with what each can do.  Ids are business-scoped user ids (see `GET /v1/ads/businesses/users`).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token.
$ad_account_id = 'ad_account_id_example'; // string | Meta ad account id (act_<n>).
$business_id = 'business_id_example'; // string | Business portfolio whose people to list.

try {
    $result = $apiInstance->listAdAccountUsers($account_id, $ad_account_id, $business_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->listAdAccountUsers: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token. | |
| **ad_account_id** | **string**| Meta ad account id (act_&lt;n&gt;). | |
| **business_id** | **string**| Business portfolio whose people to list. | |

### Return type

[**\Zernio\Model\ListAdAccountUsers200Response**](../Model/ListAdAccountUsers200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listAdAccounts()`

```php
listAdAccounts($account_id, $ad_account_id, $limit, $in_scope_only, $live): \Zernio\Model\ListAdAccounts200Response
```

List ad accounts

Lists the ad accounts a connection can manage, such as Meta ad accounts, TikTok advertisers or Google Ads customers.  `accountId` is the id of one connection. A `profileId` is not accepted: `GET /v1/accounts?category=ads&profileId=...` lists the ads connections of a profile, and `_id` is the value to pass.  Returns the platform ad accounts available for the given account (e.g. Meta ad accounts, TikTok advertiser IDs, Google Ads customer IDs).  ### Meta  Meta business-login accounts use their own system-user token.  Fresh Meta discovery includes businessId and businessName from the owning Business Manager when available. Cached entries gain these fields after the next discovery refresh.  ### TikTok agencies  1. Zernio enumerates every advertiser under every Business Center the token can read (paginated server-side). 2. It then chunks the lookup against TikTok's `/advertiser/info/` endpoint (which has a per-call cap of ≤100 IDs).  Solo advertisers without a BC fall back to the OAuth-time `advertiser_ids` list. The result is cached for 1h on the SocialAccount and lazy-refreshed on first call after expiry.  ### Google Ads  Responds `429` when Google's API quota is temporarily exhausted (instead of an empty list). Retry after a delay.  ### Reddit Ads (`redditads`)  Every Reddit ad account the connected Reddit user can reach, with `businessId`, `approvalStatus` (Reddit's `admin_approval`), `timezone` and `type`.  ### Selection (`selected`)  Every listed ad account carries `selected`: whether it is in the connection's ad-account selection. That is the ad accounts picked at connect time or in the dashboard picker, the ones Zernio syncs. On a connection without a selection every ad account is `selected: true`.  Writes through /v1/ads endpoints to an ad account with `selected: false` answer `403 ad_account_not_selected`. Add it to the selection first (dashboard picker, or `GET /v1/connect/{platform}/ads` with `adAccountIds`).  The list includes unselected ad accounts by default, except on a Meta or TikTok connection with a selection, which lists them only with `live=true`. Pass `inScopeOnly=true` to get only the ones this connection can use.  ### Ad accounts by Zernio  A connection opened with `POST /v1/connect/{platform}/zernio-managed` lists exactly one ad account, its own, with `managedByZernio: true`. `live`, `inScopeOnly` and `limit` do not change that.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Id of the connection (`_id` in `GET /v1/accounts`)
$ad_account_id = 'ad_account_id_example'; // string | Filter response to a single platform ad account ID (e.g. `act_123` for Meta, advertiser_id for TikTok). Returns at most one item.
$limit = 56; // int | Clamp the returned `accounts[]` length. Useful for typeahead pickers on agency tokens with hundreds of advertisers.
$in_scope_only = false; // bool | `true` returns only the ad accounts this connection accepts as `adAccountId` on the other /v1/ads endpoints, i.e. those inside its ad-account selection (every item then has `selected: true`).  Without it, every ad account the login can reach is listed and `selected` flags selection membership. Exception: a Meta or TikTok connection with a selection lists unselected ad accounts only with `live=true`.  - Meta, LinkedIn, X, Reddit and TikTok: drops the ad accounts with `selected: false`; a connection without a selection keeps them all. - Google Ads: also drops customers the login reaches that are not on this connection (for example ones selected on another connection of the same login), which those endpoints answer with a 400. - Pinterest: no selection, so the list is unchanged.
$live = false; // bool | `true` lists the ad accounts the login reaches live from the platform instead of the stored catalog.  A Meta or TikTok connection with an ad-account selection stores only its selected ad accounts, so without `live=true` it lists only those (a stale catalog falls back to a live listing). With it, every reachable ad account is listed, the others with `selected: false`.

try {
    $result = $apiInstance->listAdAccounts($account_id, $ad_account_id, $limit, $in_scope_only, $live);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->listAdAccounts: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Id of the connection (&#x60;_id&#x60; in &#x60;GET /v1/accounts&#x60;) | |
| **ad_account_id** | **string**| Filter response to a single platform ad account ID (e.g. &#x60;act_123&#x60; for Meta, advertiser_id for TikTok). Returns at most one item. | [optional] |
| **limit** | **int**| Clamp the returned &#x60;accounts[]&#x60; length. Useful for typeahead pickers on agency tokens with hundreds of advertisers. | [optional] |
| **in_scope_only** | **bool**| &#x60;true&#x60; returns only the ad accounts this connection accepts as &#x60;adAccountId&#x60; on the other /v1/ads endpoints, i.e. those inside its ad-account selection (every item then has &#x60;selected: true&#x60;).  Without it, every ad account the login can reach is listed and &#x60;selected&#x60; flags selection membership. Exception: a Meta or TikTok connection with a selection lists unselected ad accounts only with &#x60;live&#x3D;true&#x60;.  - Meta, LinkedIn, X, Reddit and TikTok: drops the ad accounts with &#x60;selected: false&#x60;; a connection without a selection keeps them all. - Google Ads: also drops customers the login reaches that are not on this connection (for example ones selected on another connection of the same login), which those endpoints answer with a 400. - Pinterest: no selection, so the list is unchanged. | [optional] [default to false] |
| **live** | **bool**| &#x60;true&#x60; lists the ad accounts the login reaches live from the platform instead of the stored catalog.  A Meta or TikTok connection with an ad-account selection stores only its selected ad accounts, so without &#x60;live&#x3D;true&#x60; it lists only those (a stale catalog falls back to a live listing). With it, every reachable ad account is listed, the others with &#x60;selected: false&#x60;. | [optional] [default to false] |

### Return type

[**\Zernio\Model\ListAdAccounts200Response**](../Model/ListAdAccounts200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listAdLabels()`

```php
listAdLabels($account_id, $ad_account_id, $customer_id, $limit, $after): \Zernio\Model\ListAdLabels200Response
```

List ad labels

Lists the labels used to organise campaigns and ads in an ad account.  ### Meta  Pass `adAccountId=act_<n>`. Rows are Meta's `/act_X/adlabels` returned verbatim (id, name, created/updated time), paginated with `limit` / `after`.  ### Google Ads  Pass the numeric customer id as `adAccountId` (optional when the connection has a single customer).  - Returns every non-removed label as a `GoogleAdLabel` in one page (`paging.after` is always null). - Reads are cached for 10 minutes. - When the shared Google quota is exhausted, the last successful result is served with `stale: true`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio SocialAccount id. For Meta, the posting or ads variant used to resolve the token.
$ad_account_id = 'ad_account_id_example'; // string | Meta ad account id (act_<n>), or the Google Ads customer id (digits only).
$customer_id = 'customer_id_example'; // string | Google only. Alias of adAccountId, kept for existing callers.
$limit = 25; // int | Meta only. Rows per page.
$after = 'after_example'; // string | Meta only. Cursor from paging.after of the previous page.

try {
    $result = $apiInstance->listAdLabels($account_id, $ad_account_id, $customer_id, $limit, $after);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->listAdLabels: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio SocialAccount id. For Meta, the posting or ads variant used to resolve the token. | |
| **ad_account_id** | **string**| Meta ad account id (act_&lt;n&gt;), or the Google Ads customer id (digits only). | [optional] |
| **customer_id** | **string**| Google only. Alias of adAccountId, kept for existing callers. | [optional] |
| **limit** | **int**| Meta only. Rows per page. | [optional] [default to 25] |
| **after** | **string**| Meta only. Cursor from paging.after of the previous page. | [optional] |

### Return type

[**\Zernio\Model\ListAdLabels200Response**](../Model/ListAdLabels200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listAdNegativeKeywordLists()`

```php
listAdNegativeKeywordLists($account_id, $ad_account_id, $customer_id, $platform): \Zernio\Model\ListAdNegativeKeywordLists200Response
```

List negative keyword lists

Lists the shared negative keyword lists in a Google Ads account, which you can apply to many campaigns at once.  Google Ads shared negative keyword lists (shared_set type NEGATIVE_KEYWORDS). Reads are cached for 10 minutes; quota exhaustion may return the last successful result for up to 7 days with stale=true. Customer selection is limited to this connection and its account scope.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$ad_account_id = 'ad_account_id_example'; // string
$customer_id = 'customer_id_example'; // string
$platform = 'platform_example'; // string

try {
    $result = $apiInstance->listAdNegativeKeywordLists($account_id, $ad_account_id, $customer_id, $platform);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->listAdNegativeKeywordLists: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **ad_account_id** | **string**|  | [optional] |
| **customer_id** | **string**|  | [optional] |
| **platform** | **string**|  | [optional] |

### Return type

[**\Zernio\Model\ListAdNegativeKeywordLists200Response**](../Model/ListAdNegativeKeywordLists200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listAdStudies()`

```php
listAdStudies($account_id, $ad_account_id, $fields, $limit, $after): \Zernio\Model\ListAdStudies200Response
```

A/B tests and lift studies

Lists the A/B tests and lift studies on a Meta ad account, with their timing and test groups.  Lists the ad account's A/B tests and lift studies (Meta's `/act_X/ad_studies`), rows returned verbatim. The default projection covers id, name, type, timing and cells with split percentages; `fields` is a raw-passthrough override.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token.
$ad_account_id = 'ad_account_id_example'; // string | Meta ad account id (act_<n>).
$fields = id,name,type,cells{id,name,treatment_percentage}; // string | Comma-separated Graph field override. Supports nested {} projections and Graph field modifiers, so a nested edge can be paged explicitly: without a .limit() modifier the expansion runs at the Meta default page size and the tail is dropped silently.
$limit = 25; // int | Rows per page
$after = 'after_example'; // string | Cursor from paging.after of the previous page.

try {
    $result = $apiInstance->listAdStudies($account_id, $ad_account_id, $fields, $limit, $after);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->listAdStudies: ', $e->getMessage(), PHP_EOL;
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

[**\Zernio\Model\ListAdStudies200Response**](../Model/ListAdStudies200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listAdsBusinessCenters()`

```php
listAdsBusinessCenters($account_id): \Zernio\Model\ListAdsBusinessCenters200Response
```

List TikTok Business Centers

Returns the TikTok Business Centers (BCs) the connected `tiktokads` account can read. Each BC reports its advertiser count so callers can build agency-style pickers without re-walking `/v1/ads/accounts` per BC.  TikTok-only. Solo advertisers (non-agency tokens) return an empty array.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | ID of the `tiktokads` (or parent `tiktok` posting) SocialAccount

try {
    $result = $apiInstance->listAdsBusinessCenters($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->listAdsBusinessCenters: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| ID of the &#x60;tiktokads&#x60; (or parent &#x60;tiktok&#x60; posting) SocialAccount | |

### Return type

[**\Zernio\Model\ListAdsBusinessCenters200Response**](../Model/ListAdsBusinessCenters200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listAdsInstagramAccounts()`

```php
listAdsInstagramAccounts($account_id, $ad_account_id): \Zernio\Model\ListAdsInstagramAccounts200Response
```

List Instagram ad identities

Lists the Instagram accounts a Meta ad connection can run ads as, so you can pick the identity for a new ad.  Discovers identities through connected_instagram_accounts, Page linkage and Page-backed identities, with a best-effort business fallback. Business permission errors do not fail discovery. The resolved object uses the same profile-scoped resolver as ad creation; null means no identity was resolved. Format-specific observed-actor fallbacks at creative creation are not predicted.  Instagram accounts and Pages that other businesses share with the ad account's business as partner assets are listed with source business_partner, and Pages the ad account promotes with source promote_pages. These reads are best effort: a failure there never fails discovery.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio Meta Ads or Facebook SocialAccount ID.
$ad_account_id = 'ad_account_id_example'; // string | Meta ad account ID including the act_ prefix.

try {
    $result = $apiInstance->listAdsInstagramAccounts($account_id, $ad_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->listAdsInstagramAccounts: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio Meta Ads or Facebook SocialAccount ID. | |
| **ad_account_id** | **string**| Meta ad account ID including the act_ prefix. | |

### Return type

[**\Zernio\Model\ListAdsInstagramAccounts200Response**](../Model/ListAdsInstagramAccounts200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listAdsInstagramPosts()`

```php
listAdsInstagramPosts($account_id, $ad_account_id, $ig_user_id, $limit, $after): \Zernio\Model\ListAdsInstagramPosts200Response
```

List Instagram posts to boost

Lists posts from the Instagram account a Meta ad connection can reach, so you can boost one as an ad.  An existing Instagram post can be boosted this way without connecting the Instagram account separately. Each `posts[].id` is the existing-post id to send as `platformPostId` when creating the ad; Meta turns it into `source_instagram_media_id` on the creative.  Identity resolution reuses the same resolver as `/v1/ads/instagram-accounts`. `igUserId` is always checked against the identities the connection can reach and is never trusted as sent.  ### When no identity is reachable  The endpoint fails instead of returning an empty list, and the two causes stay apart:  - `403 reconnect_required`: the connection predates Instagram access, and the account must be reconnected granting Instagram access. Meta then omits `instagram_business_account` from the Page read rather than erroring, so it looks identical to having no data. - `422 instagram_business_account_unresolved`: the Page genuinely has no Instagram professional account linked.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio Meta Ads, Facebook or Instagram SocialAccount ID.
$ad_account_id = 'ad_account_id_example'; // string | Meta ad account ID including the act_ prefix. Narrows identity resolution to the Instagram accounts reachable from this ad account.
$ig_user_id = 'ig_user_id_example'; // string | Instagram identity to list. Must be one this connection can reach, otherwise the request is rejected with a 400.
$limit = 25; // int | Number of posts to return per page.
$after = 'after_example'; // string | Opaque Meta cursor from a previous response's paging.after.

try {
    $result = $apiInstance->listAdsInstagramPosts($account_id, $ad_account_id, $ig_user_id, $limit, $after);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->listAdsInstagramPosts: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio Meta Ads, Facebook or Instagram SocialAccount ID. | |
| **ad_account_id** | **string**| Meta ad account ID including the act_ prefix. Narrows identity resolution to the Instagram accounts reachable from this ad account. | [optional] |
| **ig_user_id** | **string**| Instagram identity to list. Must be one this connection can reach, otherwise the request is rejected with a 400. | [optional] |
| **limit** | **int**| Number of posts to return per page. | [optional] [default to 25] |
| **after** | **string**| Opaque Meta cursor from a previous response&#39;s paging.after. | [optional] |

### Return type

[**\Zernio\Model\ListAdsInstagramPosts200Response**](../Model/ListAdsInstagramPosts200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listAdvertisableApplications()`

```php
listAdvertisableApplications($account_id, $ad_account_id): \Zernio\Model\ListAdvertisableApplications200Response
```

List advertisable apps

Lists the mobile apps a Meta ad account can promote, with their platforms and store links, for app install campaigns.  Lists applications available to a Meta ad account, their supported platforms and unmodified object store URLs. A listed app still needs a configured mobile platform and store URL to run install promotion.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio Meta Ads or Facebook SocialAccount ID.
$ad_account_id = 'ad_account_id_example'; // string | Meta ad account ID including the act_ prefix.

try {
    $result = $apiInstance->listAdvertisableApplications($account_id, $ad_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->listAdvertisableApplications: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio Meta Ads or Facebook SocialAccount ID. | |
| **ad_account_id** | **string**| Meta ad account ID including the act_ prefix. | |

### Return type

[**\Zernio\Model\ListAdvertisableApplications200Response**](../Model/ListAdvertisableApplications200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listCustomConversions()`

```php
listCustomConversions($account_id, $ad_account_id): \Zernio\Model\ListAdCustomConversions200Response
```

List custom conversions

The first path of `GET /v1/ads/conversions/custom-conversions` (`listAdCustomConversions`), which does the same with `accountId` as a parameter. It keeps working.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Meta ads SocialAccount id.
$ad_account_id = 'ad_account_id_example'; // string | Meta ad account id (act_<n>).

try {
    $result = $apiInstance->listCustomConversions($account_id, $ad_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->listCustomConversions: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Meta ads SocialAccount id. | |
| **ad_account_id** | **string**| Meta ad account id (act_&lt;n&gt;). | |

### Return type

[**\Zernio\Model\ListAdCustomConversions200Response**](../Model/ListAdCustomConversions200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listHighDemandPeriods()`

```php
listHighDemandPeriods($account_id, $campaign_id, $ad_set_id, $limit, $after): \Zernio\Model\ListHighDemandPeriods200Response
```

List high-demand periods

Lists the scheduled budget increases set on a Meta campaign or ad set.  Scheduled budget increases (Meta's budget-scheduling API). The Graph edge lives on the campaign and ad-set nodes only, so exactly one of `campaignId` / `adSetId` (platform ids) is required. Rows returned verbatim (budget_value, budget_value_type, time window, recurrence).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token.
$campaign_id = 'campaign_id_example'; // string | Platform campaign id. Exactly one of campaignId / adSetId.
$ad_set_id = 'ad_set_id_example'; // string | Platform ad set id. Exactly one of campaignId / adSetId.
$limit = 25; // int | Rows per page
$after = 'after_example'; // string | Cursor from paging.after of the previous page.

try {
    $result = $apiInstance->listHighDemandPeriods($account_id, $campaign_id, $ad_set_id, $limit, $after);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->listHighDemandPeriods: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token. | |
| **campaign_id** | **string**| Platform campaign id. Exactly one of campaignId / adSetId. | [optional] |
| **ad_set_id** | **string**| Platform ad set id. Exactly one of campaignId / adSetId. | [optional] |
| **limit** | **int**| Rows per page | [optional] [default to 25] |
| **after** | **string**| Cursor from paging.after of the previous page. | [optional] |

### Return type

[**\Zernio\Model\ListHighDemandPeriods200Response**](../Model/ListHighDemandPeriods200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listManagedAdReviews()`

```php
listManagedAdReviews($ad_id, $account_id, $enrollment_id, $status, $limit, $cursor): \Zernio\Model\ListManagedAdReviews200Response
```

List the Zernio check of ads

The Zernio check of each ad on the workspace's ad accounts by Zernio, newest first: where it stands (`stage`), the sentence to show (`message`) and, for an edit of a live ad, the edit's own check (`pendingChange`).  An ad that did not pass or was paused does not deliver and spends nothing.  Answers 404 unless ad accounts by Zernio are enabled for your workspace. Needs a full-access key or a signed-in session (a profile-scoped key answers 403), and a role that manages the workspace's billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$ad_id = 'ad_id_example'; // string | Only the review for this ad (adId).
$account_id = 'account_id_example'; // string | Only reviews for this account (matches managedAdAccountId or the connected ads accountId).
$enrollment_id = 'enrollment_id_example'; // string | Only reviews for accounts belonging to this business (enrollmentId).
$status = 'status_example'; // string | Only reviews with this status.
$limit = 50; // int
$cursor = 'cursor_example'; // string | Opaque cursor from the previous response's pagination.nextCursor.

try {
    $result = $apiInstance->listManagedAdReviews($ad_id, $account_id, $enrollment_id, $status, $limit, $cursor);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->listManagedAdReviews: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **ad_id** | **string**| Only the review for this ad (adId). | [optional] |
| **account_id** | **string**| Only reviews for this account (matches managedAdAccountId or the connected ads accountId). | [optional] |
| **enrollment_id** | **string**| Only reviews for accounts belonging to this business (enrollmentId). | [optional] |
| **status** | **string**| Only reviews with this status. | [optional] |
| **limit** | **int**|  | [optional] [default to 50] |
| **cursor** | **string**| Opaque cursor from the previous response&#39;s pagination.nextCursor. | [optional] |

### Return type

[**\Zernio\Model\ListManagedAdReviews200Response**](../Model/ListManagedAdReviews200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listMetaBusinessUsers()`

```php
listMetaBusinessUsers($account_id, $business_id): \Zernio\Model\ListMetaBusinessUsers200Response
```

Business users

Lists the people and system users of a Meta business portfolio, with the ids you need to assign them to Pages or ad accounts.  People and system users of a Meta business portfolio, with the business-scoped ids that `POST /v1/ads/accounts/users` and `POST /v1/ads/page-users` take. The connected Meta user must be an admin of the portfolio.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token.
$business_id = 'business_id_example'; // string | Meta business portfolio id.

try {
    $result = $apiInstance->listMetaBusinessUsers($account_id, $business_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->listMetaBusinessUsers: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token. | |
| **business_id** | **string**| Meta business portfolio id. | |

### Return type

[**\Zernio\Model\ListMetaBusinessUsers200Response**](../Model/ListMetaBusinessUsers200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listMetaBusinesses()`

```php
listMetaBusinesses($account_id, $limit, $after): \Zernio\Model\ListMetaBusinesses200Response
```

Businesses list

Lists the Meta business portfolios the connected user belongs to, with their verification status.  Business Manager portfolios the connected Meta user belongs to (Meta's `/me/businesses`), rows returned verbatim (id, name, verification_status, created_time). Token-scoped, so no `adAccountId` is needed. For TikTok Business Centers use `GET /v1/ads/business-centers`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token.
$limit = 25; // int | Rows per page
$after = 'after_example'; // string | Cursor from paging.after of the previous page.

try {
    $result = $apiInstance->listMetaBusinesses($account_id, $limit, $after);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->listMetaBusinesses: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token. | |
| **limit** | **int**| Rows per page | [optional] [default to 25] |
| **after** | **string**| Cursor from paging.after of the previous page. | [optional] |

### Return type

[**\Zernio\Model\ListMetaBusinesses200Response**](../Model/ListMetaBusinesses200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listPageUsers()`

```php
listPageUsers($account_id, $page_id, $business_id): \Zernio\Model\ListPageUsers200Response
```

Page users of a business

Lists the people in a business portfolio who are assigned to a Facebook Page it owns or was shared as a partner.  People of a business portfolio assigned to a Facebook Page the portfolio owns or was granted as a partner (`POST /v1/accounts/{accountId}/business-partners` on the owner side).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token.
$page_id = 'page_id_example'; // string | Facebook Page id.
$business_id = 'business_id_example'; // string | Business portfolio whose people to list.

try {
    $result = $apiInstance->listPageUsers($account_id, $page_id, $business_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->listPageUsers: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token. | |
| **page_id** | **string**| Facebook Page id. | |
| **business_id** | **string**| Business portfolio whose people to list. | |

### Return type

[**\Zernio\Model\ListPageUsers200Response**](../Model/ListPageUsers200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listTikTokAdPixels()`

```php
listTikTokAdPixels($account_id, $ad_account_id, $advertiser_id, $code): \Zernio\Model\ListTikTokAdPixels200Response
```

List TikTok ad pixels

Lists pixels and their supported optimization events for a connected TikTok Ads account. The advertiser defaults to the first advertiser on the connection. Reconnect if Pixel Management permission has not been granted.  For Meta pixels, use `GET /v1/accounts/{accountId}/tracking-tags` with the `accountId` of the Meta Ads connection (platform `metaads`).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio SocialAccount ID.
$ad_account_id = 'ad_account_id_example'; // string | Platform ad account ID (TikTok advertiser id, digits only). Defaults to the first advertiser on the connection.
$advertiser_id = 'advertiser_id_example'; // string | Alias of adAccountId, kept for existing callers
$code = 'code_example'; // string | Filter by a Pixel Code.

try {
    $result = $apiInstance->listTikTokAdPixels($account_id, $ad_account_id, $advertiser_id, $code);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->listTikTokAdPixels: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio SocialAccount ID. | |
| **ad_account_id** | **string**| Platform ad account ID (TikTok advertiser id, digits only). Defaults to the first advertiser on the connection. | [optional] |
| **advertiser_id** | **string**| Alias of adAccountId, kept for existing callers | [optional] |
| **code** | **string**| Filter by a Pixel Code. | [optional] |

### Return type

[**\Zernio\Model\ListTikTokAdPixels200Response**](../Model/ListTikTokAdPixels200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listValueRuleSets()`

```php
listValueRuleSets($account_id, $ad_account_id, $limit, $after): \Zernio\Model\ListValueRuleSets200Response
```

List value rule sets

Lists a Meta ad account's value rule sets, which raise or lower bids for audience segments you value differently.  Lists the ad account's value rule sets (Meta's `/act_X/value_rule_set`). A value rule set adjusts the auction bid up or down for audience segments you value differently; attach one to an ad set with `valueRuleSetId` on `POST /v1/ads/create` or `PUT /v1/ads/ad-sets/{adSetId}`.  Rows are returned in the same camelCase shape the `PUT` body takes, ids included, so a set round-trips 1:1: **the update is a full replace, not a patch**, so you GET, mutate and send the whole thing back.  Limits: 6 rule sets per ad account, 10 rules per set, 4 criteria per rule.  **Rule order is semantic.** Rules are evaluated in array order and only the FIRST matching rule adjusts the bid for an overlapping audience. The order you send is the order that is stored and returned.  Eligibility: value rule sets apply only to ad sets on the `LOWEST_COST_WITHOUT_CAP` (auto-bid) or `COST_CAP` bid strategies. Meta rejects the rest server-side.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token.
$ad_account_id = 'ad_account_id_example'; // string | Meta ad account id (act_<n>).
$limit = 25; // int | Rows per page
$after = 'after_example'; // string | Cursor from paging.after of the previous page. Meta does not document paging on this edge; `after` comes back null when it omits cursors.

try {
    $result = $apiInstance->listValueRuleSets($account_id, $ad_account_id, $limit, $after);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->listValueRuleSets: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio SocialAccount id (posting or ads variant) used to resolve the Meta token. | |
| **ad_account_id** | **string**| Meta ad account id (act_&lt;n&gt;). | |
| **limit** | **int**| Rows per page | [optional] [default to 25] |
| **after** | **string**| Cursor from paging.after of the previous page. Meta does not document paging on this edge; &#x60;after&#x60; comes back null when it omits cursors. | [optional] |

### Return type

[**\Zernio\Model\ListValueRuleSets200Response**](../Model/ListValueRuleSets200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `pauseManagedAdAccount()`

```php
pauseManagedAdAccount($account_id): \Zernio\Model\SetManagedAdAccountMonthlyCap200Response
```

Pause an ad account by Zernio

Pauses a whole ad account by Zernio: every running campaign stops now and comes back on when you resume it (`POST /v1/ads/accounts/{accountId}/resume`). A paused account spends nothing.  Works on an account that is running or paused for its budget (`canPause`); an account you already paused is returned as it stands.  ### Errors  - 400 `invalid_field_value` on `accountId`: not an ad account by Zernio. - 409 `invalid_resource_state`: the account is neither running nor paused for its budget (still opening, paused by Zernio after a policy check, suspended, closing or closed). The message says which.  Answers 404 unless ad accounts by Zernio are enabled for the account's workspace.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ads account id of the ad account by Zernio.

try {
    $result = $apiInstance->pauseManagedAdAccount($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->pauseManagedAdAccount: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ads account id of the ad account by Zernio. | |

### Return type

[**\Zernio\Model\SetManagedAdAccountMonthlyCap200Response**](../Model/SetManagedAdAccountMonthlyCap200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `prefillManagedAdsEnrollment()`

```php
prefillManagedAdsEnrollment($prefill_managed_ads_enrollment_request): \Zernio\Model\PrefillManagedAdsEnrollment200Response
```

Look up the business in a public registry

The legal name and registered address a public registry holds, to fill in the application: VIES for an EU VAT number, Companies House for a UK company number. Send `vatId` or `companyNumber`. Every field is null when no registry answered (Spain and Germany never disclose them through VIES).  Send `website` to check the site your ads will link to, as an ad reviewer meets it. Google and Meta disapprove ads to a site that fails it; it never blocks applying.  - `website.verdict`: `platform_admin` for a site builder's admin (admin.shopify.com), `password_protected`, `coming_soon`, `unreachable`, else `ok`. - `website.suggestedWebsite`: the public address an admin URL names (admin.shopify.com/store/acme gives acme.myshopify.com). - `website.industry`: `ecommerce` when the site is an online store for sure, else null. - `website` is null when the site could not be checked, and absent when none was sent.  - 429 `rate_limited`: 10 lookups a minute per workspace.  Answers 404 unless ad accounts by Zernio are enabled for your workspace. Needs an owner or billing admin with access to every profile, through a full-access key or a signed-in session.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$prefill_managed_ads_enrollment_request = new \Zernio\Model\PrefillManagedAdsEnrollmentRequest(); // \Zernio\Model\PrefillManagedAdsEnrollmentRequest

try {
    $result = $apiInstance->prefillManagedAdsEnrollment($prefill_managed_ads_enrollment_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->prefillManagedAdsEnrollment: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **prefill_managed_ads_enrollment_request** | [**\Zernio\Model\PrefillManagedAdsEnrollmentRequest**](../Model/PrefillManagedAdsEnrollmentRequest.md)|  | |

### Return type

[**\Zernio\Model\PrefillManagedAdsEnrollment200Response**](../Model/PrefillManagedAdsEnrollment200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `recheckManagedAdReview()`

```php
recheckManagedAdReview($ad_id): \Zernio\Model\RecheckManagedAdReview200Response
```

Ask for a recheck of a paused ad

\"Ask for a recheck\" on an ad Zernio paused, once what the pause named is fixed: the Zernio check runs again. A pass (`passed: true`) does not switch the ad on in the response; Zernio starts reviewing it immediately and the ad stays paused until that decision completes.  ### Errors  - 404 `resource_not_found`: no review of this ad in your workspace. - 409 `invalid_resource_state`: the ad is not paused by Zernio, or it already passed its recheck. - 429 `rate_limited`: once every 15 minutes per ad, and once a day after Zernio kept it paused.  Answers 404 unless ad accounts by Zernio are enabled for your workspace and Zernio's reviewers are on. Needs a full-access key or a signed-in session (a profile-scoped key answers 403), and a role that manages the workspace's billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$ad_id = 'ad_id_example'; // string | The Zernio ad id.

try {
    $result = $apiInstance->recheckManagedAdReview($ad_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->recheckManagedAdReview: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **ad_id** | **string**| The Zernio ad id. | |

### Return type

[**\Zernio\Model\RecheckManagedAdReview200Response**](../Model/RecheckManagedAdReview200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `removeAccountCallAsset()`

```php
removeAccountCallAsset($account_id, $asset_id, $stage, $ad_account_id, $customer_id): \Zernio\Model\RemoveAccountCallout200Response
```

Remove account call asset

Detaches a call asset from the Google Ads account level, leaving it on any campaigns or ad groups that still use it.  Removes the customer_asset attachment only. The underlying shared asset and its campaign or ad-group attachments remain. Fields go in the query string. A JSON body with the same fields is also accepted and, when sent, the query string is ignored.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio Google Ads connection id.
$asset_id = 'asset_id_example'; // string | Numeric Google Ads asset id.
$stage = True; // bool | Send true to store this write as a staged change instead of applying it. The response is `202` with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later.
$ad_account_id = 'ad_account_id_example'; // string | Platform ad account ID (Google customer ID, digits only). Required when the connection has multiple customers.
$customer_id = 'customer_id_example'; // string | Alias of adAccountId, kept for existing callers

try {
    $result = $apiInstance->removeAccountCallAsset($account_id, $asset_id, $stage, $ad_account_id, $customer_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->removeAccountCallAsset: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio Google Ads connection id. | |
| **asset_id** | **string**| Numeric Google Ads asset id. | |
| **stage** | **bool**| Send true to store this write as a staged change instead of applying it. The response is &#x60;202&#x60; with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later. | [optional] |
| **ad_account_id** | **string**| Platform ad account ID (Google customer ID, digits only). Required when the connection has multiple customers. | [optional] |
| **customer_id** | **string**| Alias of adAccountId, kept for existing callers | [optional] |

### Return type

[**\Zernio\Model\RemoveAccountCallout200Response**](../Model/RemoveAccountCallout200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `removeAccountCallout()`

```php
removeAccountCallout($account_id, $asset_id, $stage, $ad_account_id, $customer_id): \Zernio\Model\RemoveAccountCallout200Response
```

Remove account callout

Detaches a callout from the Google Ads account level, leaving it on any campaigns or ad groups that still use it.  Removes the customer_asset attachment only. The underlying shared asset and its campaign or ad-group attachments remain. Fields go in the query string. A JSON body with the same fields is also accepted and, when sent, the query string is ignored.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio Google Ads connection id.
$asset_id = 'asset_id_example'; // string | Numeric Google Ads asset id.
$stage = True; // bool | Send true to store this write as a staged change instead of applying it. The response is `202` with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later.
$ad_account_id = 'ad_account_id_example'; // string | Platform ad account ID (Google customer ID, digits only). Required when the connection has multiple customers.
$customer_id = 'customer_id_example'; // string | Alias of adAccountId, kept for existing callers

try {
    $result = $apiInstance->removeAccountCallout($account_id, $asset_id, $stage, $ad_account_id, $customer_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->removeAccountCallout: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio Google Ads connection id. | |
| **asset_id** | **string**| Numeric Google Ads asset id. | |
| **stage** | **bool**| Send true to store this write as a staged change instead of applying it. The response is &#x60;202&#x60; with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later. | [optional] |
| **ad_account_id** | **string**| Platform ad account ID (Google customer ID, digits only). Required when the connection has multiple customers. | [optional] |
| **customer_id** | **string**| Alias of adAccountId, kept for existing callers | [optional] |

### Return type

[**\Zernio\Model\RemoveAccountCallout200Response**](../Model/RemoveAccountCallout200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `removeAccountSitelink()`

```php
removeAccountSitelink($account_id, $asset_id, $stage, $ad_account_id, $customer_id): \Zernio\Model\RemoveAccountCallout200Response
```

Remove account sitelink

Detaches a sitelink from the Google Ads account level, leaving it on any campaigns or ad groups that still use it.  Removes the customer_asset attachment only. The underlying shared asset and its campaign or ad-group attachments remain. Fields go in the query string. A JSON body with the same fields is also accepted and, when sent, the query string is ignored.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio Google Ads connection id.
$asset_id = 'asset_id_example'; // string | Numeric Google Ads asset id.
$stage = True; // bool | Send true to store this write as a staged change instead of applying it. The response is `202` with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later.
$ad_account_id = 'ad_account_id_example'; // string | Platform ad account ID (Google customer ID, digits only). Required when the connection has multiple customers.
$customer_id = 'customer_id_example'; // string | Alias of adAccountId, kept for existing callers

try {
    $result = $apiInstance->removeAccountSitelink($account_id, $asset_id, $stage, $ad_account_id, $customer_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->removeAccountSitelink: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio Google Ads connection id. | |
| **asset_id** | **string**| Numeric Google Ads asset id. | |
| **stage** | **bool**| Send true to store this write as a staged change instead of applying it. The response is &#x60;202&#x60; with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later. | [optional] |
| **ad_account_id** | **string**| Platform ad account ID (Google customer ID, digits only). Required when the connection has multiple customers. | [optional] |
| **customer_id** | **string**| Alias of adAccountId, kept for existing callers | [optional] |

### Return type

[**\Zernio\Model\RemoveAccountCallout200Response**](../Model/RemoveAccountCallout200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `removeAccountStructuredSnippet()`

```php
removeAccountStructuredSnippet($account_id, $asset_id, $stage, $ad_account_id, $customer_id): \Zernio\Model\RemoveAccountCallout200Response
```

Remove account snippet

Detaches a structured snippet from the Google Ads account level, leaving it on any campaigns or ad groups that still use it.  Removes the customer_asset attachment only. The underlying shared asset and its campaign or ad-group attachments remain. Fields go in the query string. A JSON body with the same fields is also accepted and, when sent, the query string is ignored.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio Google Ads connection id.
$asset_id = 'asset_id_example'; // string | Numeric Google Ads asset id.
$stage = True; // bool | Send true to store this write as a staged change instead of applying it. The response is `202` with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later.
$ad_account_id = 'ad_account_id_example'; // string | Platform ad account ID (Google customer ID, digits only). Required when the connection has multiple customers.
$customer_id = 'customer_id_example'; // string | Alias of adAccountId, kept for existing callers

try {
    $result = $apiInstance->removeAccountStructuredSnippet($account_id, $asset_id, $stage, $ad_account_id, $customer_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->removeAccountStructuredSnippet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio Google Ads connection id. | |
| **asset_id** | **string**| Numeric Google Ads asset id. | |
| **stage** | **bool**| Send true to store this write as a staged change instead of applying it. The response is &#x60;202&#x60; with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later. | [optional] |
| **ad_account_id** | **string**| Platform ad account ID (Google customer ID, digits only). Required when the connection has multiple customers. | [optional] |
| **customer_id** | **string**| Alias of adAccountId, kept for existing callers | [optional] |

### Return type

[**\Zernio\Model\RemoveAccountCallout200Response**](../Model/RemoveAccountCallout200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `removeAdAccountUser()`

```php
removeAdAccountUser($account_id, $ad_account_id, $user_id, $stage): \Zernio\Model\RemoveAdAccountUser200Response
```

Remove a user from an ad account

Removes a person's access to a Meta ad account assigned through your business portfolio.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio SocialAccount id used to resolve the Meta token.
$ad_account_id = 'ad_account_id_example'; // string | Meta ad account id (act_<n>).
$user_id = 'user_id_example'; // string | Business-scoped user id.
$stage = True; // bool | Send true to store this write as a staged change instead of applying it. The response is `202` with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later.

try {
    $result = $apiInstance->removeAdAccountUser($account_id, $ad_account_id, $user_id, $stage);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->removeAdAccountUser: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio SocialAccount id used to resolve the Meta token. | |
| **ad_account_id** | **string**| Meta ad account id (act_&lt;n&gt;). | |
| **user_id** | **string**| Business-scoped user id. | |
| **stage** | **bool**| Send true to store this write as a staged change instead of applying it. The response is &#x60;202&#x60; with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later. | [optional] |

### Return type

[**\Zernio\Model\RemoveAdAccountUser200Response**](../Model/RemoveAdAccountUser200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `removeAdLabel()`

```php
removeAdLabel($label_id, $account_id, $stage, $ad_account_id, $customer_id): \Zernio\Model\RemoveAdLabel200Response
```

Remove a Google Ads label

Deletes a Google Ads label and removes it from everything it was attached to.  Google drops it from every campaign, ad group, ad and keyword it was attached to.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$label_id = 'label_id_example'; // string | Google label id
$account_id = 'account_id_example'; // string | Zernio SocialAccount id (Google Ads)
$stage = True; // bool | Send true to store this write as a staged change instead of applying it. The response is `202` with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later.
$ad_account_id = 'ad_account_id_example'; // string | Google customer id. Required when the connection has multiple customers.
$customer_id = 'customer_id_example'; // string | Alias of adAccountId

try {
    $result = $apiInstance->removeAdLabel($label_id, $account_id, $stage, $ad_account_id, $customer_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->removeAdLabel: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **label_id** | **string**| Google label id | |
| **account_id** | **string**| Zernio SocialAccount id (Google Ads) | |
| **stage** | **bool**| Send true to store this write as a staged change instead of applying it. The response is &#x60;202&#x60; with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later. | [optional] |
| **ad_account_id** | **string**| Google customer id. Required when the connection has multiple customers. | [optional] |
| **customer_id** | **string**| Alias of adAccountId | [optional] |

### Return type

[**\Zernio\Model\RemoveAdLabel200Response**](../Model/RemoveAdLabel200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `removePageUser()`

```php
removePageUser($account_id, $page_id, $user_id, $stage): \Zernio\Model\RemovePageUser200Response
```

Remove a user from a Page

Removes a person's access to a Facebook Page assigned through your business portfolio.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio SocialAccount id used to resolve the Meta token.
$page_id = 'page_id_example'; // string | Facebook Page id.
$user_id = 'user_id_example'; // string | Business-scoped user id.
$stage = True; // bool | Send true to store this write as a staged change instead of applying it. The response is `202` with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later.

try {
    $result = $apiInstance->removePageUser($account_id, $page_id, $user_id, $stage);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->removePageUser: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio SocialAccount id used to resolve the Meta token. | |
| **page_id** | **string**| Facebook Page id. | |
| **user_id** | **string**| Business-scoped user id. | |
| **stage** | **bool**| Send true to store this write as a staged change instead of applying it. The response is &#x60;202&#x60; with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later. | [optional] |

### Return type

[**\Zernio\Model\RemovePageUser200Response**](../Model/RemovePageUser200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `replaceAdNegativeKeywordListKeywords()`

```php
replaceAdNegativeKeywordListKeywords($list_id, $replace_ad_negative_keyword_list_keywords_request, $idempotency_key): \Zernio\Model\ReplaceAdNegativeKeywordListKeywords200Response
```

Replace negative list keywords

Replaces all keywords in a shared Google Ads negative keyword list (or clears it), affecting every campaign that uses the list.  - Existing keywords are diffed by normalized text and match type. - Creates and removals are applied atomically in one mutation. Unchanged criteria retain their ids. - Send an empty keywords array to clear the list. - Changes affect every campaign using this list.  ### Quota  Each create or removal consumes one daily operation; the entire batch must fit the remaining quota.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$list_id = 'list_id_example'; // string
$replace_ad_negative_keyword_list_keywords_request = {"accountId":"69ce75d483e990e1c01ccfe4","adAccountId":"9122445560","keywords":["free",{"text":"jobs","matchType":"phrase"}]}; // \Zernio\Model\ReplaceAdNegativeKeywordListKeywordsRequest
$idempotency_key = 'idempotency_key_example'; // string | Optional client-generated unique key (e.g. a UUID) that makes retries safe.  - Same key + same body: replays the original response. - Same key + different body: 422. - Key still processing: 409.  A request cut off mid-handler (e.g. by a function timeout) can leave its key in progress, answering 409 until the key expires after 24 hours.  On the Ads create, boost and duplicate endpoints, a same-body retry runs again once the cut-off request started more than 15 minutes ago.

try {
    $result = $apiInstance->replaceAdNegativeKeywordListKeywords($list_id, $replace_ad_negative_keyword_list_keywords_request, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->replaceAdNegativeKeywordListKeywords: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **list_id** | **string**|  | |
| **replace_ad_negative_keyword_list_keywords_request** | [**\Zernio\Model\ReplaceAdNegativeKeywordListKeywordsRequest**](../Model/ReplaceAdNegativeKeywordListKeywordsRequest.md)|  | |
| **idempotency_key** | **string**| Optional client-generated unique key (e.g. a UUID) that makes retries safe.  - Same key + same body: replays the original response. - Same key + different body: 422. - Key still processing: 409.  A request cut off mid-handler (e.g. by a function timeout) can leave its key in progress, answering 409 until the key expires after 24 hours.  On the Ads create, boost and duplicate endpoints, a same-body retry runs again once the cut-off request started more than 15 minutes ago. | [optional] |

### Return type

[**\Zernio\Model\ReplaceAdNegativeKeywordListKeywords200Response**](../Model/ReplaceAdNegativeKeywordListKeywords200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `replyToAdComment()`

```php
replyToAdComment($ad_id, $comment_id, $reply_to_ad_comment_request, $since, $until): \Zernio\Model\ReplyToAdComment200Response
```

Reply to an ad comment

Reply to a first-level TikTok ad comment. Replies to replies are rejected. The response commentId identifies the new reply.  This operation is not idempotent; do not blindly retry an uncertain response.  ### Requirements  - Requires Ads access. The ad is resolved within the caller's accessible profiles. - Requires a TT_USER or CUSTOMIZED_USER identity with comment-management permission.  ### Identity resolution  Unknown identity and video item fields are resolved only when needed for this action, then persisted for reuse. Comment-specific fields take precedence.  - 404 ad_not_found: TikTok no longer returns the ad needed to resolve identity. Check deletion or archival in TikTok Ads Manager. Listing can still succeed. - 403 feature_not_available: unsupported or unavailable identity. - 403 insufficient_permissions: denied access to ad details, with reconnect guidance and the upstream platformError.  ### Comment verification  Before moderation, Zernio verifies that the comment belongs to this ad using TikTok's ad-group comment listing.  - The default search window is the last 30 days. - Use since/until for older comments, with at most 30 days between the dates. - Lookups scan at most 2,000 ad-group comments; narrow the date window if exceeded.  ### Meta  Meta returns 501 feature_not_available with guidance to use the existing inbox comment endpoints and the account/post IDs from GET /v1/ads/{adId}/comments.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$ad_id = 'ad_id_example'; // string | Internal Zernio ad ID or indexed platform ad ID.
$comment_id = 'comment_id_example'; // string | TikTok comment ID from the ad comment listing. A Meta comment ID (post_comment) answers 501 with the inbox comment endpoints to use.
$reply_to_ad_comment_request = {"text":"Thanks for your question!"}; // \Zernio\Model\ReplyToAdCommentRequest
$since = 'since_example'; // string | Start date of the comment lookup window, as YYYY-MM-DD or an ISO 8601 date-time with Z or an offset (its UTC date is used). Defaults to 30 days before until.
$until = 'until_example'; // string | End date of the comment lookup window, as YYYY-MM-DD or an ISO 8601 date-time with Z or an offset (its UTC date is used). Defaults to today in UTC.

try {
    $result = $apiInstance->replyToAdComment($ad_id, $comment_id, $reply_to_ad_comment_request, $since, $until);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->replyToAdComment: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **ad_id** | **string**| Internal Zernio ad ID or indexed platform ad ID. | |
| **comment_id** | **string**| TikTok comment ID from the ad comment listing. A Meta comment ID (post_comment) answers 501 with the inbox comment endpoints to use. | |
| **reply_to_ad_comment_request** | [**\Zernio\Model\ReplyToAdCommentRequest**](../Model/ReplyToAdCommentRequest.md)|  | |
| **since** | **string**| Start date of the comment lookup window, as YYYY-MM-DD or an ISO 8601 date-time with Z or an offset (its UTC date is used). Defaults to 30 days before until. | [optional] |
| **until** | **string**| End date of the comment lookup window, as YYYY-MM-DD or an ISO 8601 date-time with Z or an offset (its UTC date is used). Defaults to today in UTC. | [optional] |

### Return type

[**\Zernio\Model\ReplyToAdComment200Response**](../Model/ReplyToAdComment200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `resendManagedAdsVerification()`

```php
resendManagedAdsVerification($request_body): \Zernio\Model\ResendManagedAdsVerification200Response
```

Deprecated no-op; email verification codes are no longer sent

Deprecated compatibility no-op. Email verification codes are no longer required or sent; accepts and ignores any body, mutates nothing, and returns `{ deprecated: true, sent: false, message }`.  Answers 404 unless ad accounts by Zernio are enabled for your workspace. Needs an owner or billing admin with access to every profile, through a full-access key or a signed-in session.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$request_body = NULL; // array<string,mixed>

try {
    $result = $apiInstance->resendManagedAdsVerification($request_body);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->resendManagedAdsVerification: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **request_body** | [**array<string,mixed>**](../Model/mixed.md)|  | [optional] |

### Return type

[**\Zernio\Model\ResendManagedAdsVerification200Response**](../Model/ResendManagedAdsVerification200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `resumeManagedAdAccount()`

```php
resumeManagedAdAccount($account_id): \Zernio\Model\SetManagedAdAccountMonthlyCap200Response
```

Resume an ad account by Zernio

Ends your pause of an ad account by Zernio (`canResume`): the campaigns that were running when you paused it switch back on immediately in the background, once the balance allows. An account that is running or paused for its budget (balance or spend limit) is returned as it stands.  ### Errors  - 400 `invalid_field_value` on `accountId`: not an ad account by Zernio. - 409 `invalid_resource_state`: the account is not paused by you and not running (still opening, paused by Zernio after a policy check, suspended, closing or closed). The message says which.  Answers 404 unless ad accounts by Zernio are enabled for the account's workspace.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ads account id of the ad account by Zernio.

try {
    $result = $apiInstance->resumeManagedAdAccount($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->resumeManagedAdAccount: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ads account id of the ad account by Zernio. | |

### Return type

[**\Zernio\Model\SetManagedAdAccountMonthlyCap200Response**](../Model/SetManagedAdAccountMonthlyCap200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `revokeAdAccountUserInvitation()`

```php
revokeAdAccountUserInvitation($account_id, $ad_account_id, $invitation_id, $stage): \Zernio\Model\RevokeAdAccountUserInvitation200Response
```

Revoke a user access invitation

Withdraws an email invitation to a Google Ads account that has not been accepted yet.  Removes the invitation `invitationId` (from GET on this path) from `adAccountId`. It no longer works from the email, and the address can be invited again.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Google ads SocialAccount id.
$ad_account_id = 'ad_account_id_example'; // string | Google Ads customer id, digits only.
$invitation_id = 'invitation_id_example'; // string | Numeric invitation id from GET /v1/ads/accounts/user-invitations.
$stage = True; // bool | Send true to store this write as a staged change instead of applying it. The response is `202` with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later.

try {
    $result = $apiInstance->revokeAdAccountUserInvitation($account_id, $ad_account_id, $invitation_id, $stage);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->revokeAdAccountUserInvitation: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Google ads SocialAccount id. | |
| **ad_account_id** | **string**| Google Ads customer id, digits only. | |
| **invitation_id** | **string**| Numeric invitation id from GET /v1/ads/accounts/user-invitations. | |
| **stage** | **bool**| Send true to store this write as a staged change instead of applying it. The response is &#x60;202&#x60; with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later. | [optional] |

### Return type

[**\Zernio\Model\RevokeAdAccountUserInvitation200Response**](../Model/RevokeAdAccountUserInvitation200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `setManagedAdAccountMonthlyCap()`

```php
setManagedAdAccountMonthlyCap($account_id, $set_managed_ad_account_monthly_cap_request): \Zernio\Model\SetManagedAdAccountMonthlyCap200Response
```

Set the monthly cap of an ad account by Zernio

Sets, or removes with null, your own monthly spend cap on an ad account by Zernio, in USD cents. The month is the calendar month in the account's time zone.  Zernio pauses the account before it passes the cap (`GET /v1/ads/budget` shows `pause.reason: monthly_limit`) and switches it back on on the 1st of the month, once the cap is removed, or once it is raised so this month's spend sits more than 10% below it.  Spend the network reports late can still land a little over it.  ### Errors  - 400 `invalid_field_value` on `accountId`: not an ad account by Zernio. - 409 `invalid_resource_state`: the account is closed.  Answers 404 unless ad accounts by Zernio are enabled for the account's workspace. Needs an owner or billing admin of that workspace with access to every profile, through a full-access key or a signed-in session.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ads account id of the ad account by Zernio.
$set_managed_ad_account_monthly_cap_request = new \Zernio\Model\SetManagedAdAccountMonthlyCapRequest(); // \Zernio\Model\SetManagedAdAccountMonthlyCapRequest

try {
    $result = $apiInstance->setManagedAdAccountMonthlyCap($account_id, $set_managed_ad_account_monthly_cap_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->setManagedAdAccountMonthlyCap: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ads account id of the ad account by Zernio. | |
| **set_managed_ad_account_monthly_cap_request** | [**\Zernio\Model\SetManagedAdAccountMonthlyCapRequest**](../Model/SetManagedAdAccountMonthlyCapRequest.md)|  | |

### Return type

[**\Zernio\Model\SetManagedAdAccountMonthlyCap200Response**](../Model/SetManagedAdAccountMonthlyCap200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `setUpAdAccountBilling()`

```php
setUpAdAccountBilling($set_up_ad_account_billing_request): \Zernio\Model\SetUpAdAccountBilling200Response
```

Set up ad account billing (monthly invoicing)

Bills a Google Ads account to a monthly invoicing payments account of a manager above it, and proposes its account budget, so the account can serve without anyone opening Google Ads.  ### Monthly invoicing only  Google's API cannot add a card or other payment method. So `paymentsAccountId` must be one of the manager's monthly invoicing (consolidated billing) payments accounts listed by GET /v1/ads/accounts/billing.  A manager without monthly invoicing has none, and billing has to be added in Google Ads instead.  ### What it creates  1. A billing setup (Google's BillingSetupService) that starts now on that payments account. 2. An account budget proposal that starts now and never ends: unlimited by default, or capped at `spendingLimit` in the account currency.  Google reviews the budget offline, usually within an hour. Until then the setup reads `APPROVED_HELD` and ads do not serve.  ### Existing billing  This call never replaces existing billing. It is refused with 409 when:  - the customer's current billing setup already has a budget; - the customer is billed to another payments account.  A current setup on the same payments account without a budget (for example after a budget rejection) is reused, so resending the same request finishes it.  ### Retries and validation  Not idempotent and never retried: after a 502 with details.creationStatus=unknown, read GET /v1/ads/accounts/billing before retrying.  Google has no dry run for billing setups. So `validateOnly: true` checks the payments account and the existing billing without creating anything, and asks Google to validate the budget when a setup would be reused.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$set_up_ad_account_billing_request = {"accountId":"69ce75d483e990e1c01ccfe4","adAccountId":"5551234567","paymentsAccountId":"1234-5678-9012-3456","spendingLimit":5000}; // \Zernio\Model\SetUpAdAccountBillingRequest

try {
    $result = $apiInstance->setUpAdAccountBilling($set_up_ad_account_billing_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->setUpAdAccountBilling: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **set_up_ad_account_billing_request** | [**\Zernio\Model\SetUpAdAccountBillingRequest**](../Model/SetUpAdAccountBillingRequest.md)|  | |

### Return type

[**\Zernio\Model\SetUpAdAccountBilling200Response**](../Model/SetUpAdAccountBilling200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `startManagedMerchantCenter()`

```php
startManagedMerchantCenter($platform, $managed_ad_account_id, $start_managed_merchant_center_request): \Zernio\Model\StartManagedMerchantCenter200Response
```

Set up Merchant Center for a Google ad account by Zernio

Opens the account's Merchant Center under Zernio's, fed by a connected Shopify or WooCommerce store (Zernio serves its feed) or by a product feed URL, and answers the meta tag and the DNS record that prove the website is yours.  Add one, then call `POST .../merchant-center/check`; Zernio also re-checks every 15 minutes. Send `storeAccountId` or `feedUrl`, not both. Repeating it for the same website answers the Merchant Center as it stands.  ### Errors  - 400 `invalid_field_value` on `storeAccountId`: not a Shopify or WooCommerce store connected in the account's workspace. - 409 `invalid_resource_state`: the account is not open, it is set up for another website, or another ad account by Zernio holds this website. - 503 `temporarily_unavailable`: Merchant Center is not available yet.  Answers 404 unless ad accounts by Zernio are enabled for the account's workspace, and for an account you cannot reach. Needs an owner or billing admin of that workspace with access to every profile, through a full-access key or a signed-in session.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$platform = 'platform_example'; // string
$managed_ad_account_id = 'managed_ad_account_id_example'; // string | The ad account by Zernio's id.
$start_managed_merchant_center_request = new \Zernio\Model\StartManagedMerchantCenterRequest(); // \Zernio\Model\StartManagedMerchantCenterRequest

try {
    $result = $apiInstance->startManagedMerchantCenter($platform, $managed_ad_account_id, $start_managed_merchant_center_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->startManagedMerchantCenter: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **platform** | **string**|  | |
| **managed_ad_account_id** | **string**| The ad account by Zernio&#39;s id. | |
| **start_managed_merchant_center_request** | [**\Zernio\Model\StartManagedMerchantCenterRequest**](../Model/StartManagedMerchantCenterRequest.md)|  | |

### Return type

[**\Zernio\Model\StartManagedMerchantCenter200Response**](../Model/StartManagedMerchantCenter200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `stopManagedAdAccountSpend()`

```php
stopManagedAdAccountSpend($account_id): \Zernio\Model\SetManagedAdAccountMonthlyCap200Response
```

Stop all ad spend on an ad account by Zernio

\"Stop all ad spend\": pauses every running campaign of an ad account by Zernio and leaves the account open. Switch campaigns back on one by one. To pause and later resume the whole account, use `POST /v1/ads/accounts/{accountId}/pause`.  ### Errors  - 400 `invalid_field_value` on `accountId`: not an ad account by Zernio. - 409 `invalid_resource_state`: the account is closed or was never created at the network.  Answers 404 unless ad accounts by Zernio are enabled for the account's workspace.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ads account id of the ad account by Zernio.

try {
    $result = $apiInstance->stopManagedAdAccountSpend($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->stopManagedAdAccountSpend: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ads account id of the ad account by Zernio. | |

### Return type

[**\Zernio\Model\SetManagedAdAccountMonthlyCap200Response**](../Model/SetManagedAdAccountMonthlyCap200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateAccountCallAssets()`

```php
updateAccountCallAssets($update_account_call_assets_request): \Zernio\Model\UpdateAccountCallouts200Response
```

Update account call assets

Edits existing Google Ads call assets in place; the change applies everywhere that call asset is used.  Send updates with assetResourceName and the fields to change. An asset is shared: changes affect every attachment using it. Send countryCode and phoneNumber on every update. Omitted optional fields stay unchanged. The operation consumes the Google operations budget and invalidates affected cached lists.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$update_account_call_assets_request = {"accountId":"64b1f0c8a1b2c3d4e5f60718","adAccountId":"1234567890","updates":[{"assetResourceName":"customers/1234567890/assets/123","callAsset":{"countryCode":"US","phoneNumber":"(555) 987-6543"}}]}; // \Zernio\Model\UpdateAccountCallAssetsRequest

try {
    $result = $apiInstance->updateAccountCallAssets($update_account_call_assets_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->updateAccountCallAssets: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **update_account_call_assets_request** | [**\Zernio\Model\UpdateAccountCallAssetsRequest**](../Model/UpdateAccountCallAssetsRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateAccountCallouts200Response**](../Model/UpdateAccountCallouts200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateAccountCallouts()`

```php
updateAccountCallouts($update_account_callouts_request): \Zernio\Model\UpdateAccountCallouts200Response
```

Update account callouts

Edits existing Google Ads callouts in place; the change applies everywhere that callout is used.  Send updates with assetResourceName and the fields to change. An asset is shared: changes affect every attachment using it. Omitted fields stay unchanged. The operation consumes the Google operations budget and invalidates affected cached lists.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$update_account_callouts_request = {"accountId":"64b1f0c8a1b2c3d4e5f60718","adAccountId":"1234567890","updates":[{"assetResourceName":"customers/1234567890/assets/123","calloutAsset":{"calloutText":"Simple integration"}}]}; // \Zernio\Model\UpdateAccountCalloutsRequest

try {
    $result = $apiInstance->updateAccountCallouts($update_account_callouts_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->updateAccountCallouts: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **update_account_callouts_request** | [**\Zernio\Model\UpdateAccountCalloutsRequest**](../Model/UpdateAccountCalloutsRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateAccountCallouts200Response**](../Model/UpdateAccountCallouts200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateAccountSitelinks()`

```php
updateAccountSitelinks($update_account_sitelinks_request): \Zernio\Model\UpdateAccountCallouts200Response
```

Update account sitelinks

Edits existing Google Ads sitelinks in place; the change applies everywhere that sitelink is used.  Send updates with assetResourceName and the fields to change. An asset is shared: changes affect every attachment using it. Omitted fields stay unchanged. The operation consumes the Google operations budget and invalidates affected cached lists.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$update_account_sitelinks_request = {"accountId":"64b1f0c8a1b2c3d4e5f60718","adAccountId":"1234567890","updates":[{"assetResourceName":"customers/1234567890/assets/123","sitelinkAsset":{"linkText":"Explore pricing"},"finalUrls":["https://zernio.com/pricing"]}]}; // \Zernio\Model\UpdateAccountSitelinksRequest

try {
    $result = $apiInstance->updateAccountSitelinks($update_account_sitelinks_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->updateAccountSitelinks: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **update_account_sitelinks_request** | [**\Zernio\Model\UpdateAccountSitelinksRequest**](../Model/UpdateAccountSitelinksRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateAccountCallouts200Response**](../Model/UpdateAccountCallouts200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateAccountStructuredSnippets()`

```php
updateAccountStructuredSnippets($update_account_structured_snippets_request): \Zernio\Model\UpdateAccountCallouts200Response
```

Update account snippets

Edits existing Google Ads structured snippets in place; the change applies everywhere that snippet is used.  Send updates with assetResourceName and the fields to change. An asset is shared: changes affect every attachment using it. Omitted fields stay unchanged. The operation consumes the Google operations budget and invalidates affected cached lists.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$update_account_structured_snippets_request = {"accountId":"64b1f0c8a1b2c3d4e5f60718","adAccountId":"1234567890","updates":[{"assetResourceName":"customers/1234567890/assets/123","structuredSnippetAsset":{"header":"Types","values":["Scheduling","Reporting","Messaging"]}}]}; // \Zernio\Model\UpdateAccountStructuredSnippetsRequest

try {
    $result = $apiInstance->updateAccountStructuredSnippets($update_account_structured_snippets_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->updateAccountStructuredSnippets: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **update_account_structured_snippets_request** | [**\Zernio\Model\UpdateAccountStructuredSnippetsRequest**](../Model/UpdateAccountStructuredSnippetsRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateAccountCallouts200Response**](../Model/UpdateAccountCallouts200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateAdAccount()`

```php
updateAdAccount($update_ad_account_request): \Zernio\Model\UpdateAdAccount200Response
```

Update ad account settings

Changes a Meta ad account's name, spend cap or default EU DSA beneficiary and payor.  Pass any combination of fields. On Google Ads, only URL tracking fields apply (see below). Other platforms return 400.  ### Spend cap  `spendCap` is the total the account may spend before Meta pauses every campaign in it, in whole units of the account currency.  - `spendCap: null` removes the cap. - `resetAmountSpent: true` restarts the amount counted against it from zero. - Meta allows 10 spend cap changes per ad account per day (`spendCap`, `resetAmountSpent` and `spendCap: null` all count). Past that the call answers 429 `spend_cap_change_limit_reached` at once, and retrying fails until Meta's window resets.  When `name`, `spendCap` or `resetAmountSpent` is passed, the response carries `settings`: the account's finances re-read after the write (same shape as `GET /v1/ads/accounts/finance`). The effective cap can be confirmed in one call.  ### DSA defaults  Sets the default DSA beneficiary and payor on the ad account (EU DSA, Article 26). Set them once and every EU-targeted call to `/v1/ads/create`, `/v1/ads/boost` and `/v1/ads/ctwa` on that ad account can omit `dsaBeneficiary`/`dsaPayor`: Meta applies the defaults automatically.  The values are written to the ad account on Meta, the same setting Ads Manager edits. Nothing is stored in Zernio, and defaults already set in Ads Manager work identically.  Zernio never guesses these values for you. Beneficiary and payor are legal disclosures shown to EU users, so you must provide the entity names explicitly. Use `GET /v1/ads/dsa-recommendations` to offer suggestions in your UI.  If `defaultDsaPayor` is omitted, the beneficiary is also set as the payor. That covers the common case where the same entity benefits from and pays for the ads. Read the current values back with `GET /v1/ads/dsa-defaults`.  ### Google: account-level URL tracking  On a Google Ads connection, `adAccountId` is the customer id and only `trackingUrlTemplate` / `finalUrlSuffix` are accepted (the Meta fields return 400).  - They write `customer.tracking_url_template` and `customer.final_url_suffix`, one update mask leaf per field sent. - An empty string clears the field. - The response carries `urlTracking` with the values written.  For one campaign, send the same fields to PUT /v1/ads/campaigns/{campaignId}.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$update_ad_account_request = {"accountId":"64b1f0c8a1b2c3d4e5f60718","adAccountId":"act_123456789","spendCap":500}; // \Zernio\Model\UpdateAdAccountRequest

try {
    $result = $apiInstance->updateAdAccount($update_ad_account_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->updateAdAccount: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **update_ad_account_request** | [**\Zernio\Model\UpdateAdAccountRequest**](../Model/UpdateAdAccountRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateAdAccount200Response**](../Model/UpdateAdAccount200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateAdAccountManagerLink()`

```php
updateAdAccountManagerLink($update_ad_account_manager_link_request): \Zernio\Model\GoogleAdsManagerLink
```

Accept, decline, cancel or end a manager link

Accepts, declines or cancels a Google Ads manager invitation, or ends an existing manager-client link.  Changes one manager-client link, identified by `managerCustomerId`, `clientCustomerId` and `managerLinkId` (all from GET /v1/ads/accounts/hierarchy).  ### Actions  - `accept` and `decline`: answer a pending invitation as the client (CustomerManagerLinkService). The connection's Google user needs direct access to the client account; access through a manager is not enough, because the link does not exist yet. - `cancel`: withdraws a pending invitation, as the manager (CustomerClientLinkService). - `unlink`: ends an active link, as the manager (CustomerClientLinkService).  Send `validateOnly: true` to have Google check the change without applying it.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$update_ad_account_manager_link_request = new \Zernio\Model\UpdateAdAccountManagerLinkRequest(); // \Zernio\Model\UpdateAdAccountManagerLinkRequest

try {
    $result = $apiInstance->updateAdAccountManagerLink($update_ad_account_manager_link_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->updateAdAccountManagerLink: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **update_ad_account_manager_link_request** | [**\Zernio\Model\UpdateAdAccountManagerLinkRequest**](../Model/UpdateAdAccountManagerLinkRequest.md)|  | |

### Return type

[**\Zernio\Model\GoogleAdsManagerLink**](../Model/GoogleAdsManagerLink.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateAdLabel()`

```php
updateAdLabel($label_id, $update_ad_label_request): \Zernio\Model\UpdateAdLabel200Response
```

Update a Google Ads label

Changes a Google Ads label's name, color or description.  Only the fields sent are written.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$label_id = 'label_id_example'; // string | Google label id
$update_ad_label_request = new \Zernio\Model\UpdateAdLabelRequest(); // \Zernio\Model\UpdateAdLabelRequest

try {
    $result = $apiInstance->updateAdLabel($label_id, $update_ad_label_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->updateAdLabel: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **label_id** | **string**| Google label id | |
| **update_ad_label_request** | [**\Zernio\Model\UpdateAdLabelRequest**](../Model/UpdateAdLabelRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateAdLabel200Response**](../Model/UpdateAdLabel200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateAdNegativeKeywordList()`

```php
updateAdNegativeKeywordList($list_id, $update_ad_negative_keyword_list_request, $idempotency_key): \Zernio\Model\UpdateAdNegativeKeywordList200Response
```

Rename a negative keyword list

Renames a shared Google Ads negative keyword list without changing its keywords or the campaigns using it.  Keywords and campaign associations are unchanged. Use the keywords endpoint to edit the desired keyword set.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$list_id = 'list_id_example'; // string
$update_ad_negative_keyword_list_request = {"accountId":"69ce75d483e990e1c01ccfe4","adAccountId":"9122445560","name":"Excluded searches renamed"}; // \Zernio\Model\UpdateAdNegativeKeywordListRequest
$idempotency_key = 'idempotency_key_example'; // string | Optional client-generated unique key (e.g. a UUID) that makes retries safe.  - Same key + same body: replays the original response. - Same key + different body: 422. - Key still processing: 409.  A request cut off mid-handler (e.g. by a function timeout) can leave its key in progress, answering 409 until the key expires after 24 hours.  On the Ads create, boost and duplicate endpoints, a same-body retry runs again once the cut-off request started more than 15 minutes ago.

try {
    $result = $apiInstance->updateAdNegativeKeywordList($list_id, $update_ad_negative_keyword_list_request, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->updateAdNegativeKeywordList: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **list_id** | **string**|  | |
| **update_ad_negative_keyword_list_request** | [**\Zernio\Model\UpdateAdNegativeKeywordListRequest**](../Model/UpdateAdNegativeKeywordListRequest.md)|  | |
| **idempotency_key** | **string**| Optional client-generated unique key (e.g. a UUID) that makes retries safe.  - Same key + same body: replays the original response. - Same key + different body: 422. - Key still processing: 409.  A request cut off mid-handler (e.g. by a function timeout) can leave its key in progress, answering 409 until the key expires after 24 hours.  On the Ads create, boost and duplicate endpoints, a same-body retry runs again once the cut-off request started more than 15 minutes ago. | [optional] |

### Return type

[**\Zernio\Model\UpdateAdNegativeKeywordList200Response**](../Model/UpdateAdNegativeKeywordList200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateManagedAdsEnrollment()`

```php
updateManagedAdsEnrollment($update_managed_ads_enrollment_request): \Zernio\Model\UpdateManagedAdsEnrollment200Response
```

Add verification details to the application

Adds what Google's advertiser verification asked for to the workspace's live application: the registered address, the company registration document, or the photo ID of the business's authorized representative. Send at least one.  Upload a document first with `POST /v1/ads/managed/enrollment/document`, then send its `documentKey` here.  ### Errors  - 400 `invalid_field_value` on a document key: not this workspace's upload, not uploaded yet, or not a PDF, JPEG or PNG of at most 10 MB. - 400 `missing_required_field` on `enrollmentId` (`details.reason: enrollment_required`): several businesses qualify; send `enrollmentId`. `details.enrollments` lists them. - 409 `invalid_resource_state`: the workspace has no live application.  Answers 404 unless ad accounts by Zernio are enabled for your workspace. Needs an owner or billing admin with access to every profile, through a full-access key or a signed-in session.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$update_managed_ads_enrollment_request = new \Zernio\Model\UpdateManagedAdsEnrollmentRequest(); // \Zernio\Model\UpdateManagedAdsEnrollmentRequest

try {
    $result = $apiInstance->updateManagedAdsEnrollment($update_managed_ads_enrollment_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->updateManagedAdsEnrollment: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **update_managed_ads_enrollment_request** | [**\Zernio\Model\UpdateManagedAdsEnrollmentRequest**](../Model/UpdateManagedAdsEnrollmentRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateManagedAdsEnrollment200Response**](../Model/UpdateManagedAdsEnrollment200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateValueRuleSet()`

```php
updateValueRuleSet($value_rule_set_id, $update_value_rule_set_request): \Zernio\Model\UpdateValueRuleSet200Response
```

Replace a value rule set

Replaces a Meta value rule set with the rules you send, so any rule left out is deleted.  **THIS IS A FULL REPLACE, NOT A PATCH.** Meta's update is declarative: the body you send becomes the rule set.  - `GET /v1/ads/value-rule-sets/{valueRuleSetId}` FIRST. - Keep a rule or criterion by echoing its `id`. - Create one by including the object WITHOUT an `id`. - Delete one by OMITTING it from the array. There is no warning and no undo.  `name` and `rules` are both required for exactly this reason: a partial body would silently destroy every rule left out.  **Rule order is semantic**: the array order you send is the evaluation order, and only the first matching rule adjusts the bid for an overlapping audience.  Existing rule sets created elsewhere may contain `LOCATION_DMA` criteria. Those went inert on 2026-06-22 and are rejected here; migrate them to `LOCATION_COMSCORE_MARKET`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$value_rule_set_id = 'value_rule_set_id_example'; // string | Platform value rule set id.
$update_value_rule_set_request = new \Zernio\Model\UpdateValueRuleSetRequest(); // \Zernio\Model\UpdateValueRuleSetRequest

try {
    $result = $apiInstance->updateValueRuleSet($value_rule_set_id, $update_value_rule_set_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->updateValueRuleSet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **value_rule_set_id** | **string**| Platform value rule set id. | |
| **update_value_rule_set_request** | [**\Zernio\Model\UpdateValueRuleSetRequest**](../Model/UpdateValueRuleSetRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateValueRuleSet200Response**](../Model/UpdateValueRuleSet200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `verifyManagedAdsContactEmail()`

```php
verifyManagedAdsContactEmail($request_body): \Zernio\Model\VerifyManagedAdsContactEmail200Response
```

Deprecated no-op; email verification codes are no longer required

Deprecated compatibility no-op. Email verification codes are no longer required or verified; accepts and ignores any body, mutates nothing, and returns `{ deprecated: true, sent: false, message }`.  Answers 404 unless ad accounts by Zernio are enabled for your workspace. Needs an owner or billing admin with access to every profile, through a full-access key or a signed-in session.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$request_body = NULL; // array<string,mixed>

try {
    $result = $apiInstance->verifyManagedAdsContactEmail($request_body);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->verifyManagedAdsContactEmail: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **request_body** | [**array<string,mixed>**](../Model/mixed.md)|  | [optional] |

### Return type

[**\Zernio\Model\VerifyManagedAdsContactEmail200Response**](../Model/VerifyManagedAdsContactEmail200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `withdrawAdAccountUserInvitationApproval()`

```php
withdrawAdAccountUserInvitationApproval($account_id, $ad_account_id, $multi_party_auth_review_id, $stage): \Zernio\Model\WithdrawAdAccountUserInvitationApproval200Response
```

Withdraw an invitation awaiting multi-party approval

Cancels an email invitation that Google is still holding for a second admin's approval, so the same address can be invited again right away.  It resolves the review `multiPartyAuthReviewId` (from POST /v1/ads/accounts/user-invitations or GET on this path) to `REVOKED` through Google's MultiPartyAuthReviewService.  Only the Google user who sent the invitation can withdraw it, and only while no admin has approved or rejected it. Otherwise Google refuses and this returns a 400.  Without a withdrawal, Google refuses a new invitation to the address until the review is resolved or expires.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Google ads SocialAccount id.
$ad_account_id = 'ad_account_id_example'; // string | Google Ads customer id, digits only.
$multi_party_auth_review_id = 'multi_party_auth_review_id_example'; // string | Numeric review id from POST /v1/ads/accounts/user-invitations or GET /v1/ads/accounts/user-invitations/pending-approvals.
$stage = True; // bool | Send true to store this write as a staged change instead of applying it. The response is `202` with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later.

try {
    $result = $apiInstance->withdrawAdAccountUserInvitationApproval($account_id, $ad_account_id, $multi_party_auth_review_id, $stage);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdAccountsApi->withdrawAdAccountUserInvitationApproval: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Google ads SocialAccount id. | |
| **ad_account_id** | **string**| Google Ads customer id, digits only. | |
| **multi_party_auth_review_id** | **string**| Numeric review id from POST /v1/ads/accounts/user-invitations or GET /v1/ads/accounts/user-invitations/pending-approvals. | |
| **stage** | **bool**| Send true to store this write as a staged change instead of applying it. The response is &#x60;202&#x60; with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later. | [optional] |

### Return type

[**\Zernio\Model\WithdrawAdAccountUserInvitationApproval200Response**](../Model/WithdrawAdAccountUserInvitationApproval200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
