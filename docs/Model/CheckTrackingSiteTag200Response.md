# # CheckTrackingSiteTag200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**result** | **string** | What the page shows:  - &#x60;tag&#x60;: the site&#39;s tag is in the page. - &#x60;tag-manager&#x60;: the page loads Google Tag Manager and the tag is not visible. It may be inside the container, which the page does not show. - &#x60;store-pixel&#x60;: a Shopify store whose tag runs in the app&#39;s web pixel, which the page does not show. - &#x60;missing&#x60;: none of these. - &#x60;unreachable&#x60;: the page did not load (see &#x60;failure&#x60;). |
**url** | **string** | The page that was loaded. |
**form** | **string** | How the tag found is installed: the pasted line, the site&#39;s own path (&#x60;proxyPath&#x60;), its own subdomain, or a store app (Shopify, WordPress, Wix, Webflow). Null unless &#x60;result&#x60; is &#x60;tag&#x60;. |
**failure** | [**\Zernio\Model\CheckTrackingSiteTag200ResponseFailure**](CheckTrackingSiteTag200ResponseFailure.md) |  |
**tag_manager_ids** | **string[]** | The Google Tag Manager containers the page loads (&#x60;GTM-XXXX&#x60;). |
**published_containers** | [**\Zernio\Model\CheckTrackingSiteTag200ResponsePublishedContainersInner[]**](CheckTrackingSiteTag200ResponsePublishedContainersInner.md) | Only when &#x60;result&#x60; is &#x60;tag-manager&#x60;: up to three of those containers, with whether their published version holds this site&#39;s tag. &#x60;holdsTag&#x60; is null when the container could not be read. Unpublished changes are not visible. | [optional]
**platform** | **string** | What the site is built with (shopify, webflow, wix, squarespace, framer, highlevel, wordpress, nextjs, lovable, vite), when recognized. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
