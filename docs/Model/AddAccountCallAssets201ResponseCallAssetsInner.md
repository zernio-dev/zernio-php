# # AddAccountCallAssets201ResponseCallAssetsInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**country_code** | **string** | Two-letter ISO 3166-1 alpha-2 country code of the phone number, such as US. Sent to Google in upper case. |
**phone_number** | **string** | The phone number people call, as you would dial it. Digits, spaces, +, -, . and parentheses. |
**conversion_reporting_state** | **string** | How calls from this asset count as conversions: the account&#39;s call conversion setting, the conversion action in conversionAction, or not at all. Google uses the account setting when omitted. | [optional]
**conversion_action** | **string** | Conversion action resource name that counts calls from this asset. Required when conversionReportingState is USE_RESOURCE_LEVEL_CALL_CONVERSION_ACTION, and only allowed then. | [optional]
**ad_schedule** | [**\Zernio\Model\GoogleCallAssetScheduleWindow[]**](GoogleCallAssetScheduleWindow.md) | When the call asset can show. It shows at all times when omitted. | [optional]
**asset_id** | **string** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
