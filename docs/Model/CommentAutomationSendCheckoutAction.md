# # CommentAutomationSendCheckoutAction

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**store_account_id** | **string** | Connected commerce store account ID (Shopify or WooCommerce) on the same profile. |
**product_id** | **string** | Product ID from the connected store. |
**variant_id** | **string** | Optional variant ID. Defaults to the product&#39;s first available variant. | [optional]
**quantity** | **int** | Quantity to add to the checkout cart. | [optional] [default to 1]
**button_label** | **string** | Checkout button label on the DM card (max 20 characters, defaults to Checkout). | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
