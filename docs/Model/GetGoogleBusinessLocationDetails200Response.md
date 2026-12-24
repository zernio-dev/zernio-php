# # GetGoogleBusinessLocationDetails200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**success** | **bool** |  |
**account_id** | **string** |  |
**location_id** | **string** |  |
**location** | [**\Zernio\Model\GetGoogleBusinessLocationDetails200ResponseLocation**](GetGoogleBusinessLocationDetails200ResponseLocation.md) |  |
**title** | **string** | Business name | [optional]
**regular_hours** | [**\Zernio\Model\GetGoogleBusinessLocationDetails200ResponseRegularHours**](GetGoogleBusinessLocationDetails200ResponseRegularHours.md) |  | [optional]
**special_hours** | [**\Zernio\Model\GetGoogleBusinessLocationDetails200ResponseSpecialHours**](GetGoogleBusinessLocationDetails200ResponseSpecialHours.md) |  | [optional]
**profile** | [**\Zernio\Model\GetGoogleBusinessLocationDetails200ResponseProfile**](GetGoogleBusinessLocationDetails200ResponseProfile.md) |  | [optional]
**website_uri** | **string** |  | [optional]
**phone_numbers** | [**\Zernio\Model\GetGoogleBusinessLocationDetails200ResponsePhoneNumbers**](GetGoogleBusinessLocationDetails200ResponsePhoneNumbers.md) |  | [optional]
**categories** | [**\Zernio\Model\GetGoogleBusinessLocationDetails200ResponseCategories**](GetGoogleBusinessLocationDetails200ResponseCategories.md) |  | [optional]
**service_items** | [**\Zernio\Model\GetGoogleBusinessLocationDetails200ResponseServiceItemsInner[]**](GetGoogleBusinessLocationDetails200ResponseServiceItemsInner.md) | Services offered (returned when readMask includes &#39;serviceItems&#39;) | [optional]
**name** | **string** | Google resource name, &#x60;locations/{locationId}&#x60; | [optional]
**latlng** | [**\Zernio\Model\GetGoogleBusinessLocationDetails200ResponseLatlng**](GetGoogleBusinessLocationDetails200ResponseLatlng.md) |  | [optional]
**storefront_address** | [**\Zernio\Model\GetGoogleBusinessLocationDetails200ResponseStorefrontAddress**](GetGoogleBusinessLocationDetails200ResponseStorefrontAddress.md) |  | [optional]
**service_area** | [**\Zernio\Model\GetGoogleBusinessLocationDetails200ResponseServiceArea**](GetGoogleBusinessLocationDetails200ResponseServiceArea.md) |  | [optional]
**open_info** | [**\Zernio\Model\GetGoogleBusinessLocationDetails200ResponseOpenInfo**](GetGoogleBusinessLocationDetails200ResponseOpenInfo.md) |  | [optional]
**metadata** | [**\Zernio\Model\GetGoogleBusinessLocationDetails200ResponseMetadata**](GetGoogleBusinessLocationDetails200ResponseMetadata.md) |  | [optional]
**more_hours** | [**\Zernio\Model\GetGoogleBusinessLocationDetails200ResponseMoreHoursInner[]**](GetGoogleBusinessLocationDetails200ResponseMoreHoursInner.md) | Extra hours for a department or a type of customer | [optional]
**store_code** | **string** | Your own identifier for the location (returned when readMask includes &#39;storeCode&#39;) | [optional]
**language_code** | **string** | Language of the location (returned when readMask includes &#39;languageCode&#39;) | [optional]
**labels** | **string[]** | Your private tags (returned when readMask includes &#39;labels&#39;) | [optional]
**relationship_data** | [**\Zernio\Model\GetGoogleBusinessLocationDetails200ResponseRelationshipData**](GetGoogleBusinessLocationDetails200ResponseRelationshipData.md) |  | [optional]
**ad_words_location_extensions** | [**\Zernio\Model\GetGoogleBusinessLocationDetails200ResponseAdWordsLocationExtensions**](GetGoogleBusinessLocationDetails200ResponseAdWordsLocationExtensions.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
