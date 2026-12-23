# # CommerceMessageRef

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**type** | **string** |  |
**store_account_id** | **string** | Connected commerce store account ID (Shopify or WooCommerce). |
**product_id** | **string** | Single product ID from the connected store. Mutually exclusive with productIds. | [optional]
**product_ids** | **string[]** | Up to 10 product IDs for a WhatsApp product_list or carousel, or an Instagram/Facebook link-card carousel. Mutually exclusive with productId. | [optional]
**variant_id** | **string** | Optional variant ID for single-product sends. Defaults to the first available variant. | [optional]
**quantity** | **int** | Quantity used when creating a checkout for a single product (defaults to 1). | [optional]
**create_checkout** | **bool** | When true on a single-product send, creates a live cart and checkout and links directly to the untouched checkoutUrl. | [optional]
**header_text** | **string** | WhatsApp product_list header text (max 60 characters). | [optional]
**section_title** | **string** | WhatsApp product_list section title (max 24 characters). | [optional]
**cta_label** | **string** | Button label shown on the card (max 20 characters). | [optional]
**catalog_id** | **string** | WhatsApp only: Meta Commerce Catalog ID linked to the WABA. When omitted, Zernio matches catalogs synced from the store and linked to the WABA. | [optional]
**prefer_native_catalog** | **bool** | WhatsApp only: when true, renders a native product or product_list message when a Meta catalog is linked; set false to always render a cta_url card. | [optional] [default to true]
**cart_id** | **string** | Cart ID to convert into a checkout when checkoutUrl is not already provided. |
**checkout_id** | **string** | Optional checkout identifier from the store. | [optional]
**checkout_url** | **string** | Direct checkout or continue URL returned by the store. Sent verbatim, never rewritten or wrapped. | [optional]
**title** | **string** | Optional card headline (max 80 characters). | [optional]
**subtitle** | **string** | Optional card subtitle or total summary (max 80 characters). | [optional]
**image_url** | **string** | Optional product or checkout header image URL. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
