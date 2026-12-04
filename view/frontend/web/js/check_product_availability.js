(function () {
    'use strict';

    window.__see_check_product_availability = async function (productId) {
        const url = new URL('impresee/product/checkAvailability', window.BASE_URL);
        url.searchParams.set('productId', productId);

        const response = await fetch(url);
        if (!response.ok) {
            throw new Error('Product availability request failed (HTTP ' + response.status + ')');
        }

        const result = await response.json();
        return result.available;
    };
}());
