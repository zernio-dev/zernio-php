# # CreateBroadcastRequestTemplate

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **string** |  | [optional]
**language** | **string** |  | [optional]
**components** | **array<string,mixed>[]** | Optional. Without it, variableMapping fills the template body. In send shape, a parameter text of \&quot;{{1}}\&quot; is filled per recipient from variableMapping position \&quot;1\&quot;. An unmapped {{n}} is refused with 400. | [optional]
**variable_mapping** | [**array<string,\Zernio\Model\CreateBroadcastRequestTemplateVariableMappingValue>**](CreateBroadcastRequestTemplateVariableMappingValue.md) | Maps template variable positions (\&quot;1\&quot;, \&quot;2\&quot;) to contact fields or static values. Resolved per recipient at send time: {\&quot;1\&quot;: {\&quot;field\&quot;: \&quot;name\&quot;}} fills {{1}} with each contact name (or \&quot;there\&quot; when it has none). | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
