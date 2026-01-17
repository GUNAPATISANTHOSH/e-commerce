// script.js
const imageInput = document.getElementById('image');
const uploadButton = document.getElementById('upload-button');
const priceComparisonTable = document.getElementById('price-comparison-table');
const productImageDiv = document.getElementById('product-image');

uploadButton.addEventListener('click', async () => {
    const imageData = new FormData();
    imageData.append('image', imageInput.files[0]);

    try {
        const response = await fetch('/upload-image', {
            method: 'POST',
            body: imageData,
        });

        const data = await response.json();

        // Update price comparison table
        document.getElementById('ajio-price-value').textContent = data.ajioPrice;
        document.getElementById('amazon-price-value').textContent = data.amazonPrice;
        document.getElementById('myntra-price-value').textContent = data.myntraPrice;
        document.getElementById('flipkart-price-value').textContent = data.flipkartPrice;

        // Update product image
        const productImage = document.createElement('img');
        productImage.src = data.productImageUrl;
        productImage.alt = 'Product Image';
        productImageDiv.appendChild(productImage);
    } catch (error) {
        console.error(error);
    }
});