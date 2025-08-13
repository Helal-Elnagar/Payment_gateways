# Google Maps Integration Setup

This document explains how to set up Google Maps integration for displaying order locations in the admin panel.

## Prerequisites

1. A Google Cloud Platform account
2. Google Maps JavaScript API enabled
3. A valid API key with proper restrictions

## Setup Instructions

### 1. Create a Google Maps API Key

1. Go to the [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project or select an existing one
3. Enable the **Maps JavaScript API**
4. Go to **Credentials** and create a new API key
5. Restrict the API key to your domain for security

### 2. Configure the API Key

Add your Google Maps API key to your `.env` file:

```env
GOOGLE_MAPS_API_KEY=your_google_maps_api_key_here
```

### 3. API Key Restrictions (Recommended)

For security, restrict your API key:

1. **Application restrictions**: HTTP referrers (web sites)
   - Add your domain: `yourdomain.com/*`
   - Add localhost for development: `localhost/*`

2. **API restrictions**: Restrict key to specific APIs
   - Maps JavaScript API
   - Places API (if needed)

### 4. Features Included

The Google Maps integration provides:

- **Interactive Map**: Shows the exact order location
- **Custom Marker**: Red marker indicating the order position
- **Info Window**: Displays order details when marker is clicked
- **Get Directions**: Direct link to Google Maps for navigation
- **Responsive Design**: Map adapts to different screen sizes

### 5. Map Display Conditions

The map will only display when:
- Order has valid latitude and longitude coordinates
- Google Maps API key is configured
- JavaScript is enabled in the browser

### 6. Troubleshooting

**Map not loading:**
- Check if API key is correctly set in `.env`
- Verify API key restrictions allow your domain
- Check browser console for JavaScript errors
- Ensure Maps JavaScript API is enabled in Google Cloud Console

**API key errors:**
- Verify the API key is valid and active
- Check if billing is enabled on your Google Cloud account
- Ensure proper API restrictions are set

### 7. Cost Considerations

Google Maps API usage may incur costs:
- First 28,000 map loads per month are free
- Additional usage is charged per 1,000 map loads
- Monitor usage in Google Cloud Console

### 8. Alternative Configuration

If you don't want to use Google Maps, you can:
1. Remove the map section from the order show page
2. Keep only the coordinates display
3. Use alternative mapping services like OpenStreetMap

## Support

For Google Maps API issues, refer to:
- [Google Maps JavaScript API Documentation](https://developers.google.com/maps/documentation/javascript)
- [Google Cloud Console](https://console.cloud.google.com/)
