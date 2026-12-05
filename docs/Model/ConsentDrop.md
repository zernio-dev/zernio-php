# # ConsentDrop

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**event_index** | **int** | Position of the event in the request&#39;s &#x60;events&#x60; array, counted from 0, also when repeats or events this destination does not take were left out. | [optional]
**event_id** | **string** |  | [optional]
**reason** | **string** | - &#x60;consent_denied&#x60;: a signal the platform needs is &#x60;DENIED&#x60;. - &#x60;consent_missing&#x60;: the visitor is in the EEA, UK or CH and the signal was never given. - &#x60;click_expired&#x60; (Google): the ad click is older than the conversion action&#39;s click-through window. - &#x60;braid_one_per_click&#x60; (Google): a gbraid or wbraid was the only click id, and the action counts one conversion per click, which takes neither. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
