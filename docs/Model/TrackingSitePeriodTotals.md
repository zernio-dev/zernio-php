# # TrackingSitePeriodTotals

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**visits** | **int** | Page views without bots or hits held as suspicious. | [optional]
**bots** | **int** | Page views from bots. | [optional]
**held** | **int** | Hits of any event held as suspicious (an automated browser, or a form bot that filled a hidden field), bots aside: stored, never sent to ad platforms and never counted in &#x60;visits&#x60;, &#x60;purchases&#x60;, &#x60;leads&#x60; or &#x60;checkouts&#x60;. | [optional]
**consented** | **int** | Page views with ad storage consent, at most &#x60;visits&#x60;. | [optional]
**purchases** | **int** | Purchases recorded on the site without hits held as suspicious. | [optional]
**recovered** | **int** | Purchases with ad consent for which no browser pixel fired, so only the server reported them. | [optional]
**leads** | **int** | Leads recorded on the site without bots or hits held as suspicious. | [optional]
**checkouts** | **int** | Checkouts started on the site without bots or hits held as suspicious. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
