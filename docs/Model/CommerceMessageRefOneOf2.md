# # CommerceMessageRefOneOf2

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**type** | **string** |  |
**store_account_id** | **string** | Connected commerce store account ID (Shopify or WooCommerce). |
**cart_id** | **string** | Cart ID to convert into a checkout when checkoutUrl is not already provided. | [optional]
**checkout_id** | **string** | Optional checkout identifier from the store. | [optional]
**checkout_url** | **string** | Direct checkout or continue URL returned by the store. Sent verbatim, never rewritten or wrapped. | [optional]
**title** | **string** | Optional card headline (max 80 characters). | [optional]
**subtitle** | **string** | Optional card subtitle or total summary (max 80 characters). | [optional]
**image_url** | **string** | Optional product or checkout header image URL. | [optional]
**cta_label** | **string** | Button label shown on the card (max 20 characters). | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
