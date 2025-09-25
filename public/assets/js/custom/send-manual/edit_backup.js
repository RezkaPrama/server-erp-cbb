// Purchase Edit Script
document.addEventListener('DOMContentLoaded', function () {
    initializeComponents();
    initializeEventListeners();
    loadExistingShippingData();
});

// Global state for cart - similar to create but with existing data
const sendState = {
    transactionType: '',
    itemType: '',
    invoiceNumber: '',
    items: [],
    tax: 0,
    hpp: 0,
    bruto: 0,
    discount1: 0,
    discount2: 0,
    discount3: 0,
    netto: 0,
    barcodeBuffer: '',
    barcodeTimer: null,
    lastKeypressTime: 0,
    totalPack: 0
};

// Initialize all components
function initializeComponents() {
    initializeTransactionChangeHandler();
    initializeSelect2();
    initializeFormValidation();
}

// Handle changes in transaction type and item type
function initializeTransactionChangeHandler() {
    $('#j_transaksi, #jenis_barang').change(function () {
        const jTransaksi = $('#j_transaksi').val();
        const jenisBarang = $('#jenis_barang option:selected').data('nama');

        if (jTransaksi && jenisBarang) {
            sendState.transactionType = jTransaksi;
            sendState.itemType = jenisBarang;
            // No need to generate invoice number in edit mode
        }
    });
}

function initializeSelect2() {
    // Initialize customer select2
    const customerSelect = $('#id_cust');
    customerSelect.select2({
        placeholder: 'Pilih Pelanggan',
        allowClear: true
    });

    // Handle customer change
    customerSelect.on('change', function () {
        const selectedCustomerId = $(this).val();
        if (selectedCustomerId) {
            fetchCustomerDetails(selectedCustomerId);
        }
    });

    // Add handler for transaction type changes
    $('#j_transaksi').on('change', function () {
        const selectedCustomerId = $('#id_cust').val();
        const selectedTransType = $(this).val();

        if (selectedCustomerId && selectedTransType) {
            fetchCustomerDetails(selectedCustomerId);
        }
    });
}

function fetchCustomerDetails(customerId) {
    $.ajax({
        url: getCustomer,
        type: 'POST',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: {
            idcust: customerId
        },
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                fillCustomerDetails(response.data);
            } else {
                showErrorToast('Data pelanggan tidak ditemukan!');
            }
        },
        error: function (xhr, status, error) {
            console.error('Error:', error);
            showErrorToast('Gagal mengambil data pelanggan!');
        }
    });
}

function fillCustomerDetails(customerData) {
    $('#cust_name').val(customerData.nama);
    $('#address_name').val(customerData.alamat);
    $('#kel').val(customerData.kelurahan);
    $('#kec').val(customerData.kecamatan);
    $('#kota_kab').val(customerData.idkota);
    $('#provinsi').val(customerData.provinsi);
}

// function loadExistingShippingData() {
//     const pathSegments = window.location.pathname.split('/');
//     const shippingId = pathSegments[pathSegments.length - 2];
//     const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

//     $.ajax({
//         url: `/api/v1/send-manual/${shippingId}/details`,
//         type: 'GET',
//         headers: {
//             'X-CSRF-TOKEN': csrfToken,
//             'Accept': 'application/json'
//         },
//         success: function (response) {
//             if (response.success) {
//                 const shipping = response.send;
//                 const details = response.send_details;

//                 // Set form fields
//                 $('#id_cust').val(shipping.id_cust).trigger('change');
//                 $('#j_transaksi').val(shipping.j_transaksi).trigger('change');
//                 $('#jenis_barang').val(shipping.id_jenis_barang).trigger('change');
//                 $('#no_faktur').val(shipping.no_faktur);
//                 $('#tgl_faktur').val(shipping.tgl_faktur);
//                 $('#idemployee').val(shipping.idemployee).trigger('change');
//                 $('#no_po').val(shipping.no_po);
//                 $('#note').val(shipping.note);

//                 // Set discount percentages
//                 $('#discount_percentage').val(shipping.discount_percentage || 0);
//                 $('#discount_percentage2').val(shipping.discount_percentage_2 || 0);
//                 $('#discount_percentage3').val(shipping.discount_percentage_3 || 0);

//                 sendState.hpp = parseFloat(shipping.hpp_amount) || 0;
//                 sendState.bruto = parseFloat(shipping.bruto_amount) || 0;
//                 sendState.discount1 = parseFloat(shipping.discount_amount) || 0;
//                 sendState.discount2 = parseFloat(shipping.discount_amount2) || 0;
//                 sendState.discount3 = parseFloat(shipping.discount_amount3) || 0;
//                 sendState.netto = parseFloat(shipping.netto_amount) || 0;

//                 // Clear existing items
//                 sendState.items = [];
//                 $('#cart-table tbody').empty();

//                 // Load items into cart
//                 details.forEach(detail => {
//                     addProductToCart({
//                         id_product: detail.id_product,
//                         barcode: detail.barcode,
//                         product_name: detail.product_name,
//                         price_sell: detail.price_pack,
//                         price_pcs: detail.price_pcs,
//                         hpp_pcs: detail.hpp_pcs,
//                         qty: detail.qty,
//                         quantity: detail.quantity,
//                         subtotal: detail.subtotal,
//                         hpp_total: detail.hpp_total
//                     });
//                 });

//                 updateCartSummary();
//             } else {
//                 showErrorToast('Data pengiriman tidak ditemukan!');
//             }
//         },
//         error: function (xhr, status, error) {
//             console.error('Error loading shipping data:', error);
//             showErrorToast('Gagal memuat data pengiriman: ' + error);
//         }
//     });
// }

function loadExistingShippingData() {
    const pathSegments = window.location.pathname.split('/');
    const shippingId = pathSegments[pathSegments.length - 2];
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    $.ajax({
        url: `/api/v1/send-manual/${shippingId}/details`,
        type: 'GET',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        },
        success: function (response) {
            if (response.success) {
                const shipping = response.send;
                const details = response.send_details;

                // Set state values
                sendState.hpp = parseFloat(shipping.hpp_amount) || 0;
                sendState.bruto = parseFloat(shipping.bruto_amount) || 0;
                sendState.discount1 = parseFloat(shipping.discount_amount) || 0;
                sendState.discount2 = parseFloat(shipping.discount_amount2) || 0;
                sendState.discount3 = parseFloat(shipping.discount_amount3) || 0;
                sendState.netto = parseFloat(shipping.netto_amount) || 0;
                sendState.totalPack = parseInt(shipping.total_pack) || 0;

                // Update display values
                updateSummaryDisplay();

                // Load other form data
                loadFormData(shipping);
                
                // Load detail items
                loadDetailItems(details);
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading data:', error);
            showErrorToast('Gagal memuat data pengiriman');
        }
    });
}

function updateSummaryDisplay() {
    // Update displayed values
    $('#hpp-amount').text('(+) ' + formatMoney(sendState.hpp));
    $('#bruto-amount').text('(+) ' + formatMoney(sendState.bruto));
    $('#discount-amount').text('(-) ' + formatMoney(sendState.discount1));
    $('#discount-amount2').text('(-) ' + formatMoney(sendState.discount2));
    $('#discount-amount3').text('(-) ' + formatMoney(sendState.discount3));
    $('#netto-amount').text(formatMoney(sendState.netto));
    $('#total-pack').text(sendState.totalPack);

    // Update hidden inputs
    $('#hpp_amount').val(sendState.hpp);
    $('#bruto_amount_input').val(sendState.bruto);
    $('#discount_amount_input').val(sendState.discount1);
    $('#discount_amount2_input').val(sendState.discount2);
    $('#discount_amount3_input').val(sendState.discount3);
    $('#netto_amount_input').val(sendState.netto);
    $('#total_pack').val(sendState.totalPack);

    // Update discount percentage displays
    const discountPercentage = $('#discount_percentage').val();
    const discountPercentage2 = $('#discount_percentage2').val();
    const discountPercentage3 = $('#discount_percentage3').val();

    $('#discount_percentage_disp').text(discountPercentage);
    $('#discount_percentage_disp2').text(discountPercentage2);
    $('#discount_percentage_disp3').text(discountPercentage3);
}

function loadFormData(shipping) {
    // Set form values
    $('#discount_percentage').val(shipping.discount_percentage || 0);
    $('#discount_percentage2').val(shipping.discount_percentage2 || 0);
    $('#discount_percentage3').val(shipping.discount_percentage3 || 0);
}

function loadDetailItems(details) {
    // Clear existing items
    sendState.items = [];
    $('#cart-body').empty();

    // Add each detail item to cart
    details.forEach(detail => {
        addProductToCart({
            id_product: detail.id_product,
            barcode: detail.barcode,
            product_name: detail.product_name,
            price_sell: detail.price_pack,
            price_pcs: detail.price_pcs,
            hpp_pcs: detail.hpp_pcs,
            qty: detail.qty,
            quantity: detail.quantity,
            subtotal: detail.subtotal,
            hpp_total: detail.hpp_total
        });
    });
}

// Helper function to format money
function formatMoney(amount) {
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
}

// Add event listeners for discount changes
$('#discount_percentage, #discount_percentage2, #discount_percentage3').on('change', function() {
    updateDiscounts();
    updateSummaryDisplay();
});

// Function to update discount calculations
function updateDiscounts() {
    const bruto = sendState.bruto;
    const disc1 = parseFloat($('#discount_percentage').val()) || 0;
    const disc2 = parseFloat($('#discount_percentage2').val()) || 0;
    const disc3 = parseFloat($('#discount_percentage3').val()) || 0;

    // Calculate discounts
    sendState.discount1 = (bruto * disc1) / 100;
    const afterDisc1 = bruto - sendState.discount1;
    
    sendState.discount2 = (afterDisc1 * disc2) / 100;
    const afterDisc2 = afterDisc1 - sendState.discount2;
    
    sendState.discount3 = (afterDisc2 * disc3) / 100;
    
    // Calculate netto
    sendState.netto = afterDisc2 - sendState.discount3;

    // Update display
    updateSummaryDisplay();
}

// Initialize form validation
function initializeFormValidation() {
    $("#send-form").on('submit', validateFormSubmission);

    const form = document.getElementById('send-form');
    const requiredInputs = form.querySelectorAll('[required]');

    requiredInputs.forEach(input => {
        input.addEventListener('change', function () {
            validateInput(this);
        });
    });
}

function validateInput(input) {
    if (input.value) {
        input.classList.remove('is-invalid');
        input.classList.add('is-valid');
    } else {
        input.classList.remove('is-valid');
        input.classList.add('is-invalid');
    }
}

function validateFormSubmission(e) {
    e.preventDefault();

    let isValid = true;
    let errors = [];

    if (sendState.items.length === 0) {
        errors.push('Artikel belum di Scan! Silakan tambahkan artikel terlebih dahulu.');
        isValid = false;
    }

    if (!$("#j_transaksi").val()) {
        errors.push('Silakan pilih Jenis Transaksi!');
        isValid = false;
    }

    if (!isValid) {
        errors.forEach(error => toastr.error(error));
        return false;
    }

    submitForm();
    return false;
}

function submitForm() {
    showLoadingDialog();

    const formData = new FormData($("#send-form")[0]);

    // Add products data
    sendState.items.forEach((item, index) => {
        appendProductToFormData(formData, item, index);
    });

    // Add summary values
    appendSummaryToFormData(formData);

    // Send the request
    $.ajax({
        url: $("#send-form").attr('action'),
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: handleSubmitSuccess,
        error: handleSubmitError
    });
}

function appendProductToFormData(formData, item, index) {
    formData.append(`products[${index}][id_product]`, item.id_product);
    formData.append(`products[${index}][barcode]`, item.barcode);
    formData.append(`products[${index}][product_name]`, item.product_name);
    formData.append(`products[${index}][qty]`, item.qty);
    formData.append(`products[${index}][price_pack]`, item.price_sell);
    formData.append(`products[${index}][price_pcs]`, item.price_pcs);
    formData.append(`products[${index}][hpp_pcs]`, item.hpp_pcs);
    formData.append(`products[${index}][hpp_total]`, item.hpp_total);
    formData.append(`products[${index}][subtotal]`, item.subtotal);
}

function appendSummaryToFormData(formData) {
    formData.append('hpp_amount', sendState.hpp);
    formData.append('bruto_amount', sendState.bruto);
    formData.append('discount_amount', sendState.discount1);
    formData.append('discount_amount2', sendState.discount2);
    formData.append('discount_amount3', sendState.discount3);
    formData.append('netto_amount', sendState.netto);
}

function showLoadingDialog() {
    Swal.fire({
        title: 'Menyimpan Perubahan...',
        allowOutsideClick: false,
        showConfirmButton: false,
        willOpen: () => {
            Swal.showLoading();
        }
    });
}

function handleSubmitSuccess(response) {
    Swal.close();

    if (response.success) {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: response.message,
            showConfirmButton: true,
            confirmButtonText: 'OK'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '/admin/inventory/send-manual';
            }
        });
    } else {
        showErrorDialog(response.message || 'Terjadi kesalahan saat memproses permintaan.');
    }
}

function handleSubmitError(xhr, status, error) {
    Swal.close();
    console.error('Error:', xhr.responseText);

    let errorMessage = 'Terjadi kesalahan saat memproses permintaan.';
    if (xhr.responseJSON && xhr.responseJSON.message) {
        errorMessage = xhr.responseJSON.message;
    }

    showErrorDialog(errorMessage);
}

function showErrorDialog(message) {
    Swal.fire({
        icon: 'error',
        title: 'Error!',
        text: message,
        confirmButtonText: 'OK'
    });
}

function addProductToCart(product) {
    const price = parseFloat(product.price_sell?.toString().replace(/[^\d.-]/g, '')) || 0;
    const hpp = parseFloat(product.hpp_pcs?.toString().replace(/[^\d.-]/g, '')) || 0;
    const quantity = parseInt(product.qty) || 1;

    const existingItemIndex = sendState.items.findIndex(item =>
        item.id_product === product.id_product || item.id_product === product.id
    );

    if (existingItemIndex !== -1) {
        // Update existing item
        const existingItem = sendState.items[existingItemIndex];
        if (product.qty) {
            // If qty is provided in product (loading existing data)
            existingItem.qty = quantity;
        } else {
            // If scanning/adding new item
            existingItem.qty += 1;
        }
        existingItem.subtotal = existingItem.qty * parseFloat(existingItem.price_pcs);
        existingItem.hpp_total = existingItem.qty * parseFloat(existingItem.hpp_pcs);
        updateCartRow(existingItemIndex);
        playSuccessSound();
    } else {
        // Add new item
        const newItem = {
            id_product: product.id_product || product.id,
            barcode: product.barcode,
            product_name: product.product_name || product.name,
            price_sell: price,
            price_pcs: price,
            hpp_pcs: hpp,
            qty: quantity,
            quantity: product.quantity,
            subtotal: price * quantity,
            hpp_total: hpp * quantity
        };
        sendState.items.push(newItem);
        addCartRow(newItem, sendState.items.length - 1);
        playSuccessSound();
    }

    updateCartSummary();
    sortCartTable();
}

function updateCartSummary() {
    // Calculate HPP total
    sendState.hpp = sendState.items.reduce((sum, item) => {
        return sum + (parseFloat(item.hpp_total) || 0);
    }, 0);

    // Calculate Bruto (total before discounts)
    sendState.bruto = sendState.items.reduce((sum, item) => {
        return sum + (parseFloat(item.subtotal) || 0);
    }, 0);

    // Calculate total pack
    sendState.totalPack = sendState.items.reduce((sum, item) => {
        return sum + (parseInt(item.qty) || 0);
    }, 0);

    // Update displays
    $("#total-pack").text(sendState.totalPack);
    $("#total_pack").val(sendState.totalPack);
    $("#total-amount").text(formatMoney(sendState.bruto));
    $("#subtotal-amount").text(formatMoney(sendState.bruto));

    // Update hidden inputs for form submission
    $('#hpp_amount').val(sendState.hpp);
    $('#bruto_amount_input').val(sendState.bruto);
    $('#discount_amount_input').val(sendState.discount1);
    $('#discount_amount2_input').val(sendState.discount2);
    $('#discount_amount3_input').val(sendState.discount3);
    $('#netto_amount_input').val(sendState.netto);

    // Update Display total
    $('#hpp-amount').text('(+) ' + formatMoney(sendState.hpp));
    $('#bruto-amount').text('(+) ' + formatMoney(sendState.bruto));
    $('#discount-amount').text('(-) ' + formatMoney(sendState.discount1));
    $('#discount-amount2').text('(-) ' + formatMoney(sendState.discount2));
    $('#discount-amount3').text('(-) ' + formatMoney(sendState.discount3));
    $('#netto-amount').text(formatMoney(sendState.netto));


    // Update discount calculations
    updateDiscounts();
}

// Modified updateCartRow for edit functionality
function updateCartRow(item) {
    const row = $(`#cart-item-${item.id_product}`);

    // Update display values
    row.find('.product-qty').val(item.qty);
    row.find('.subtotal-value').text(formatMoney(item.subtotal));

    // Update hidden input values for form submission
    row.find(`input[name="products[${item.id_product}][qty]"]`).val(item.qty);
    row.find(`input[name="products[${item.id_product}][subtotal]"]`).val(item.subtotal);
    row.find(`input[name="products[${item.id_product}][hpp_total]"]`).val(item.hpp_total);

    // Update data attributes for calculations
    row.attr('data-qty', item.qty);
    row.attr('data-subtotal', item.subtotal);
    row.attr('data-hpp', item.hpp_total);

    // Visual feedback for update
    row.addClass('updated-item-highlight');

    // Scroll to updated row
    scrollToElement(`#cart-item-${item.id_product}`);

    // Remove highlight after animation
    setTimeout(() => {
        row.removeClass('updated-item-highlight');
    }, 2000);

    // Refocus on barcode input if not loading initial data
    if (!initialDataLoading) {
        setTimeout(() => {
            $("#product-search").focus();
        }, 100);
    }
}

// Add function for initial data loading state
let initialDataLoading = false;

// Reuse existing functions from create.js
// These functions remain the same as in create.js
[
    'initializeEventListeners',
    'handleBarcodeInput',
    'handleBarcodeScanner',
    'searchProductByBarcode',
    'handleProductSearchSuccess',
    'handleProductSearchError',
    'showLoader',
    'hideLoader',
    'playSuccessSound',
    'addCartRow',
    'scrollToElement',
    'attachCartEvents',
    'increaseItemQuantity',
    'decreaseItemQuantity',
    'updateItemQuantity',
    'removeCartItem',
    'showEmptyCartMessage',
    'sortCartTable',
    'updateDiscounts',
    'updateAmountDisplay',
    'formatMoney'
].forEach(functionName => {
    if (typeof window[functionName] === 'function') {
        // Use the existing function from create.js
        eval(`${functionName} = window[functionName];`);
    }
});