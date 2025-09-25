document.addEventListener('DOMContentLoaded', function () {
    initializeComponents();
    loadExistingReceipt();
    initializeEventListeners();
});

// Global state for cart
const cartState = {
    items: [],
    totalAmount: 0,
    barcodeBuffer: '',
    barcodeTimer: null,
    lastKeypressTime: 0,
    receiptId: $('input[name="id_receipt"]').val() // Store the receipt ID
};

// Initialize all components
function initializeComponents() {
    initializeSelect2();
    focusOnBarcodeInput();
    initializeFormValidation();
}

// Load existing receipt data
function loadExistingReceipt() {
    // Get receipt ID from the last segment of URL (after /edit)
    const pathSegments = window.location.pathname.split('/');
    const receiptId = pathSegments[pathSegments.length - 2]; // Get ID before /edit
    
    // Update global state
    cartState.receiptId = receiptId;
    
    // Get CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    
    // Show loading indicator
    showPageLoader();
    
    // Fetch receipt data with correct API path
    fetch(`/api/v1/receipt-manual/${receiptId}/details`, {
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        hidePageLoader();
        
        if (data.success && data.inventory_receiving && data.inventory_receiving_detail) {
            const receiving = data.inventory_receiving;
            const details = data.inventory_receiving_detail;
            
            // Populate form fields
            document.getElementById('no_penerimaan').value = receiving.no_penerimaan;
            document.getElementById('tgl_terima').value = receiving.date || new Date().toISOString().split('T')[0];
            document.getElementById('id_warehouse_from').value = receiving.id_warehouse_from;
            
            // Trigger Select2 update if using it
            $('#id_warehouse_from').trigger('change');
            
            // Set notes if exists
            if (receiving.notes) {
                document.getElementById('notes').value = receiving.notes;
            }
            
            // Clear existing cart items
            cartState.items = [];
            $("#cart-body").empty();
            
            // Load items into cart
            if (details.length > 0) {
                cartState.items = details.map(detail => ({
                    id_product: detail.product_id,
                    barcode: detail.barcode || '',
                    product_name: detail.product_name,
                    price_pcs: parseFloat(detail.price || 0),
                    qty: parseInt(detail.qty || 1),
                    subtotal: parseFloat(detail.qty) * parseFloat(detail.price)
                }));
                
                // Add each item to the cart table
                cartState.items.forEach(item => {
                    addCartRow(item, false); // false = don't animate
                });
            } else {
                showEmptyCartMessage();
            }
            
            // Update cart summary
            updateCartSummary();
        } else {
            toastr.error(data.message || 'Failed to load receipt data');
            showEmptyCartMessage();
        }
    })
    .catch(error => {
        hidePageLoader();
        console.error('Error loading receipt data:', error);
        toastr.error('Error loading receipt data: ' + error.message);
        showEmptyCartMessage();
    });
}

// Populate receipt form with existing data
function populateReceiptForm(receipt) {
    // Set receipt number
    $('input[name="no_penerimaan"]').val(receipt.no_penerimaan);
    
    // Set warehouse
    $('#id_warehouse_from').val(receipt.id_warehouse_from).trigger('change');
    
    // Set date
    if (receipt.date) {
        $('input[name="date"]').val(receipt.date);
    }
    
    // Set notes if exists
    if (receipt.notes) {
        $('textarea[name="notes"]').val(receipt.notes);
    }
}

// Load receipt items
function loadReceiptItems(items) {
    if (!items || items.length === 0) {
        showEmptyCartMessage();
        return;
    }
    
    // Clear existing items
    $("#cart-body").empty();
    cartState.items = [];
    
    // Add each item to cart
    items.forEach(item => {
        const cartItem = {
            id_product: item.id_product,
            barcode: item.barcode,
            product_name: item.product_name,
            price_pcs: parseFloat(item.price_pcs),
            qty: parseInt(item.qty),
            subtotal: parseFloat(item.subtotal)
        };
        
        cartState.items.push(cartItem);
        addCartRow(cartItem, false); // false = don't animate
    });
    
    // Update cart summary
    updateCartSummary();
}

// Initialize Select2 elements
function initializeSelect2() {
    $('[data-control="select2"]').select2();
}

// Focus on barcode input when page loads
function focusOnBarcodeInput() {
    $("#product-search").focus();
}

// Initialize form validation
function initializeFormValidation() {
    $("#receipt-edit-form").on('submit', validateFormSubmission);
}

// Initialize all event listeners
function initializeEventListeners() {
    $("#product-search").on('keypress', handleBarcodeInput);
    
    $("#product-search").on('keyup', handleBarcodeScanner);
    
    $("#getTotalAmount").on('click', setTotalAmountToPaid);
}

// Handle barcode scanner input with Enter key
function handleBarcodeInput(e) {
    if (e.which == 13) { // Enter key pressed
        e.preventDefault();
        const barcode = $(this).val().trim();
        if (barcode) {
            searchProductByBarcode(barcode);
        }
    }
}

// Handle barcode scanner auto-detection (no Enter needed)
function handleBarcodeScanner(e) {
    const currentTime = new Date().getTime();
    const keyCode = e.which;
    
    // If this is a rapid sequence of keypresses (typical of barcode scanners)
    if (currentTime - cartState.lastKeypressTime < 50 && keyCode >= 32 && keyCode <= 126) {
        // Clear existing timer
        if (cartState.barcodeTimer) {
            clearTimeout(cartState.barcodeTimer);
        }
        
        // Add character to buffer
        cartState.barcodeBuffer += String.fromCharCode(keyCode);
        
        // Set new timer - process buffer after 50ms of inactivity
        cartState.barcodeTimer = setTimeout(() => {
            if (cartState.barcodeBuffer.length >= 5) { // Min barcode length
                searchProductByBarcode(cartState.barcodeBuffer);
                $("#product-search").val('');
            }
            cartState.barcodeBuffer = '';
        }, 50);
    } else {
        // Reset buffer if this is manual typing (slow input)
        cartState.barcodeBuffer = '';
    }
    
    cartState.lastKeypressTime = currentTime;
}

// Function to search product by barcode
function searchProductByBarcode(barcode) {
    showLoader();
    
    // Fix the API endpoint path - ensure it starts with a leading slash
    const apiUrl = `/api/v1/products/findByBarcode/${barcode}`;
    
    $.ajax({
        url: apiUrl,
        type: 'GET',
        success: handleProductSearchSuccess,
        error: handleProductSearchError
    });
}

// Handle successful product search
function handleProductSearchSuccess(response) {
    hideLoader();
    if (response.success) {
        addProductToCart(response.product);
        // Clear search input and focus back
        $("#product-search").val('').focus();
    } else {
        toastr.error(response.message || 'Product not found');
        $("#product-search").select();
    }
}

// Handle product search error
function handleProductSearchError(xhr, status, error) {
    hideLoader();
    console.error("API Error:", xhr, status, error);
    
    let errorMessage = 'Error searching for product';
    if (xhr.responseJSON && xhr.responseJSON.message) {
        errorMessage = xhr.responseJSON.message;
    }
    
    toastr.error(errorMessage);
    $("#product-search").select();
}

// Show loading spinner
function showLoader() {
    $("#search-results").html('<div class="d-flex justify-content-center p-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
}

// Hide loading spinner
function hideLoader() {
    $("#search-results").html('');
}

// Show page loader
function showPageLoader() {
    $("body").append('<div id="page-loader" class="position-fixed w-100 h-100 d-flex justify-content-center align-items-center" style="background: rgba(0,0,0,0.5); top: 0; left: 0; z-index: 9999;"><div class="spinner-border text-light" role="status"><span class="visually-hidden">Loading...</span></div></div>');
}

// Hide page loader
function hidePageLoader() {
    $("#page-loader").remove();
}

// Add product to cart
function addProductToCart(product) {
    // Parse price to ensure it's a clean number
    const price = parseFloat(product.price?.toString().replace(/[^\d.-]/g, '')) || 0;
    
    const existingItemIndex = cartState.items.findIndex(item => item.id_product === product.id);
    
    if (existingItemIndex !== -1) {
        const existingItem = cartState.items[existingItemIndex];
        existingItem.qty += 1;
        // Ensure clean calculation
        existingItem.subtotal = existingItem.qty * parseFloat(existingItem.price_pcs);
        updateCartRow(existingItem);
    } else {
        const newItem = {
            id_product: product.id,
            barcode: product.barcode,
            product_name: product.name,
            price_pcs: price, // Use cleaned price
            qty: 1,
            subtotal: price // Initial subtotal is just the price
        };
        
        cartState.items.push(newItem);
        addCartRow(newItem, true);
    }
    
    updateCartSummary();
    sortCartTable();
}

// Add a new row to the cart table
function addCartRow(item, animate = true) {
    // Remove empty cart message if exists
    $("#empty-cart-row").remove();
    
    const rowClass = animate ? 'new-item-highlight' : '';
    
    const newRow = `
        <tr id="cart-item-${item.id_product}" class="${rowClass}">
            <td class="align-middle text-center">${item.barcode}</td>
            <td class="align-middle text-center">${item.product_name}</td>
            <td class="align-middle text-end">${formatMoney(item.price_pcs)}</td>
            <td>
                <div class="input-group input-group-sm">
                    <span class="input-group-text btn btn-sm btn-secondary qty-decrease" data-product-id="${item.id_product}">-</span>
                    <input type="number" class="form-control text-center product-qty" data-product-id="${item.id_product}" 
                    value="${item.qty}" min="1" style="width: 2px; margin: 0 auto;">
                    <span class="input-group-text btn btn-sm btn-secondary qty-increase" data-product-id="${item.id_product}">+</span>
                </div>
                <input type="hidden" name="products[${item.id_product}][id_product]" value="${item.id_product}">
                <input type="hidden" name="products[${item.id_product}][barcode]" value="${item.barcode}">
                <input type="hidden" name="products[${item.id_product}][product_name]" value="${item.product_name}">
                <input type="hidden" name="products[${item.id_product}][qty]" value="${item.qty}">
                <input type="hidden" name="products[${item.id_product}][price_pcs]" value="${item.price_pcs}">
                <input type="hidden" name="products[${item.id_product}][subtotal]" value="${item.subtotal}">
            </td>
            <td class="align-middle text-end subtotal-value">${formatMoney(item.subtotal)}</td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-danger remove-item" data-product-id="${item.id_product}">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        </tr>
    `;
    
    $("#cart-body").append(newRow);
    
    if (animate) {
        // Scroll to the new row and highlight it
        scrollToElement(`#cart-item-${item.id_product}`);
        
        // Remove highlight after animation
        setTimeout(() => {
            $(`#cart-item-${item.id_product}`).removeClass('new-item-highlight');
        }, 2000);
    }
    
    // Attach event handlers to the new row
    attachCartEvents(item.id_product);
    
    if (animate) {
        // Refocus on barcode input after adding item
        setTimeout(() => {
            $("#product-search").focus();
        }, 100);
    }
}

// Update existing cart row
function updateCartRow(item) {
    const row = $(`#cart-item-${item.id_product}`);
    
    // Update values
    row.find('.product-qty').val(item.qty);
    row.find('.subtotal-value').text(`${formatMoney(item.subtotal)}`);
    row.find(`input[name="products[${item.id_product}][qty]"]`).val(item.qty);
    row.find(`input[name="products[${item.id_product}][subtotal]"]`).val(item.subtotal);
    
    // Highlight the updated row
    row.addClass('updated-item-highlight');
    
    // Scroll to the updated row
    scrollToElement(`#cart-item-${item.id_product}`);
    
    // Remove highlight after animation
    setTimeout(() => {
        row.removeClass('updated-item-highlight');
    }, 2000);
    
    // Refocus on barcode input
    setTimeout(() => {
        $("#product-search").focus();
    }, 100);
}

// Scroll to element helper
function scrollToElement(selector) {
    const element = $(selector)[0];
    if (element) {
        element.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
}

// Attach event handlers to cart items
function attachCartEvents(productId) {
    // Quantity increase button
    $(`.qty-increase[data-product-id="${productId}"]`).off('click').on('click', function() {
        increaseItemQuantity(productId);
        return false; // Prevent event bubbling
    });
    
    // Quantity decrease button
    $(`.qty-decrease[data-product-id="${productId}"]`).off('click').on('click', function() {
        decreaseItemQuantity(productId);
        return false; // Prevent event bubbling
    });
    
    // Quantity input change
    $(`.product-qty[data-product-id="${productId}"]`).off('change').on('change', function() {
        updateItemQuantity(productId, parseInt($(this).val()) || 1);
    });
    
    // Remove item button
    $(`.remove-item[data-product-id="${productId}"]`).off('click').on('click', function() {
        removeCartItem(productId);
        return false; // Prevent event bubbling
    });
}

// Increase item quantity
function increaseItemQuantity(productId) {
    const itemIndex = cartState.items.findIndex(item => item.id_product === productId);
    if (itemIndex !== -1) {
        const item = cartState.items[itemIndex];
        item.qty += 1;
        item.subtotal = item.qty * item.price_pcs;
        updateCartRow(item);
        updateCartSummary();
    }
}

// Decrease item quantity
function decreaseItemQuantity(productId) {
    const itemIndex = cartState.items.findIndex(item => item.id_product === productId);
    if (itemIndex !== -1) {
        const item = cartState.items[itemIndex];
        if (item.qty > 1) {
            item.qty -= 1;
            item.subtotal = item.qty * item.price_pcs;
            updateCartRow(item);
            updateCartSummary();
        }
    }
}

// Update item quantity directly
function updateItemQuantity(productId, newQty) {
    const qty = Math.max(1, newQty); // Ensure minimum of 1
    const itemIndex = cartState.items.findIndex(item => item.id_product === productId);
    
    if (itemIndex !== -1) {
        const item = cartState.items[itemIndex];
        item.qty = qty;
        item.subtotal = item.qty * item.price_pcs;
        updateCartRow(item);
        updateCartSummary();
    }
}

// Remove item from cart
function removeCartItem(productId) {
    // Remove from state
    cartState.items = cartState.items.filter(item => item.id_product !== productId);
    
    // Remove from DOM
    $(`#cart-item-${productId}`).fadeOut(300, function() {
        $(this).remove();
        
        // Show empty cart message if needed
        if (cartState.items.length === 0) {
            showEmptyCartMessage();
        }
        
        updateCartSummary();
        
        // Refocus on barcode input
        $("#product-search").focus();
    });
}

// Show empty cart message
function showEmptyCartMessage() {
    $("#cart-body").html(`
        <tr id="empty-cart-row">
            <td colspan="6" class="text-center">
                <div class="alert alert-warning">
                    Cari dan Pilih Bahan Baku terlebih dahulu
                </div>
            </td>
        </tr>
    `);
}

// Update cart summary
function updateCartSummary() {
    cartState.totalAmount = cartState.items.reduce((sum, item) => {
        // Ensure clean calculation
        const itemSubtotal = parseFloat(item.qty) * parseFloat(item.price_pcs);
        return sum + itemSubtotal;
    }, 0);
    
    $("#total-amount").text(formatMoney(cartState.totalAmount));
    $("#total_amount_input").val(cartState.totalAmount);
    $("#price_no_tax_input").val(cartState.totalAmount);
}

// Set total amount to paid amount
function setTotalAmountToPaid() {
    $("#paid_amount").val(cartState.totalAmount);
}

// Sort cart table by product name
function sortCartTable() {
    const rows = $("#cart-body tr").not("#empty-cart-row").get();
    
    rows.sort(function(a, b) {
        const nameA = $(a).find('td:eq(1)').text().toUpperCase();
        const nameB = $(b).find('td:eq(1)').text().toUpperCase();
        return nameA.localeCompare(nameB);
    });
    
    $.each(rows, function(index, row) {
        $("#cart-body").append(row);
    });
}

// Utility functions
function formatMoney(amount) {
    // Ensure amount is a number
    const cleanAmount = parseFloat(amount) || 0;
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(cleanAmount);
}

// Validate form submission
function validateFormSubmission(e) {
    e.preventDefault(); // Hentikan submit default
    
    let isValid = true;
    let errors = [];
    
    // Validasi items
    if (cartState.items.length === 0) {
        errors.push('Keranjang kosong! Silakan tambahkan produk terlebih dahulu.');
        isValid = false;
    }
    
    // Validasi warehouse
    if (!$("#id_warehouse_from").val()) {
        errors.push('Silakan pilih gudang asal!');
        isValid = false;
    }
    
    // Tampilkan error jika ada
    if (!isValid) {
        errors.forEach(error => toastr.error(error));
        return false;
    }
    
    // Jika valid, confirm update
    Swal.fire({
        title: 'Update Penerimaan',
        text: 'Anda yakin ingin memperbarui data penerimaan ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Update',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            submitForm();
        }
    });
    
    return false;
}

// Submit form
function submitForm() {
    const form = $("#receipt-edit-form");
    const formData = new FormData(form[0]);
    
    // Ensure receipt ID is included
    if (!formData.has('id_receipt')) {
        formData.append('id_receipt', cartState.receiptId);
    }
    
    // Hapus item yang dihapus (jika diperlukan)
    formData.append('_method', 'PUT'); // Laravel method spoofing for PUT requests
    
    // Tampilkan loading
    Swal.fire({
        title: 'Memperbarui...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    $.ajax({
        url: form.attr('action'),
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            Swal.close();
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: response.message || 'Penerimaan berhasil diperbarui',
                    showConfirmButton: true
                }).then((result) => {
                    window.location.href = '/inventory/receipt-manual'; // Sesuaikan dengan route index
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: response.message || 'Terjadi kesalahan',
                    showConfirmButton: true
                });
            }
        },
        error: function(xhr) {
            Swal.close();
            let errorMessage = 'Terjadi kesalahan';
            
            if (xhr.responseJSON) {
                if (xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                
                if (xhr.responseJSON.errors) {
                    errorMessage = Object.values(xhr.responseJSON.errors).flat().join('\n');
                }
            }
            
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: errorMessage,
                showConfirmButton: true
            });
        }
    });
}