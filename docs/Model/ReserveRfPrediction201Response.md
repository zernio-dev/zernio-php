# # ReserveRfPrediction201Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**ad_account_id** | **string** |  | [optional]
**prediction** | [**\Zernio\Model\RfPrediction**](RfPrediction.md) |  | [optional]
**warnings** | **string[]** | Present only when the reserve succeeded but its details could not be read back from Meta. &#x60;prediction&#x60; then holds only &#x60;predictionId&#x60;: the reservation exists, so use it or release it with DELETE. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
