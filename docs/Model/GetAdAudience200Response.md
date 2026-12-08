# # GetAdAudience200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**audience** | **object** |  | [optional]
**platform_data** | **object** | Fresh data from the platform API.  On a Google Ads user list it also holds &#x60;websiteRule&#x60; (a website list: &#x60;urlContains&#x60;, &#x60;includesAllVisitors&#x60;, &#x60;retentionDays&#x60;, and &#x60;editable&#x60;, false when &#x60;urlContains&#x60; cannot express its conditions), &#x60;combinedListRules&#x60; (a combined list: &#x60;operator&#x60; and &#x60;userListIds&#x60; per rule) and &#x60;googleRule&#x60; (Google&#39;s own rule). Each is null on other list types. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
