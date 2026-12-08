# # GetEvent200ResponseDeliveriesInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**account_id** | **string** |  | [optional]
**destination_id** | **string** |  | [optional]
**platform** | **string** |  | [optional]
**status** | **string** | &#x60;dropped&#x60;: not sent; &#x60;errorCode&#x60; says why (&#x60;consent_denied&#x60; or &#x60;consent_missing&#x60;; Google also &#x60;click_expired&#x60; or &#x60;braid_one_per_click&#x60;). | [optional]
**attempt** | **int** | Send attempt (1 &#x3D; the first). | [optional]
**error** | **string** |  | [optional]
**error_code** | **string** |  | [optional]
**sent_at** | **\DateTime** |  | [optional]
**value_sent** | **float** | The value this destination got, after its forwarding rule&#39;s &#x60;eventValues&#x60; or &#x60;valueOverride&#x60;. Null when it got none, and on sends before 2026-11-24. | [optional]
**currency_sent** | **string** | The currency sent with &#x60;valueSent&#x60;. | [optional]
**event_name_sent** | **string** | The event name this destination got when its forwarding rule&#39;s &#x60;eventNameMap&#x60; renamed the event. Null when it got the name the event arrived with, and on sends logged before Zernio recorded it. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
