// File: assets/js/script.js
// Custom JavaScript for Grocery Store Billing System

// Global functions for billing system
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });

    // Confirm before delete actions
    const deleteButtons = document.querySelectorAll('a[href*="delete"], button[onclick*="delete"]');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this item?')) {
                e.preventDefault();
            }
        });
    });

    // Form validation enhancement
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let valid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    valid = false;
                    field.classList.add('is-invalid');
                } else {
                    field.classList.remove('is-invalid');
                }
            });

            if (!valid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });
    });

    // Number formatting for currency display
    window.formatCurrency = function(amount) {
        return '₹' + parseFloat(amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
    };

    // Stock validation for product selection
    const productSelect = document.getElementById('product_select');
    if (productSelect) {
        productSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const stock = parseInt(selectedOption.getAttribute('data-stock'));
            const quantityInput = document.getElementById('quantity');
            
            if (stock <= 0) {
                quantityInput.disabled = true;
                quantityInput.placeholder = 'Out of stock';
            } else {
                quantityInput.disabled = false;
                quantityInput.placeholder = 'Enter quantity';
                quantityInput.max = stock;
            }
        });
    }

    // Search functionality for products
    const searchInput = document.getElementById('searchProduct');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const productOptions = document.querySelectorAll('#product_select option');
            
            productOptions.forEach(option => {
                const text = option.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    option.style.display = '';
                } else {
                    option.style.display = 'none';
                }
            });
        });
    }

    // Initialize additional features
    setupProductSelection();
    validateDateRange();
});

// Utility function to show loading state
window.showLoading = function(button) {
    const originalText = button.innerHTML;
    button.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...';
    button.disabled = true;
    return originalText;
};

window.hideLoading = function(button, originalText) {
    button.innerHTML = originalText;
    button.disabled = false;
};

// Auto-calculate functions for billing
window.calculateLineTotal = function(quantity, price) {
    return parseFloat(quantity) * parseFloat(price);
};

// Print bill functionality
window.printBill = function() {
    window.print();
};

// Auto-focus on quantity input when product is selected
window.setupProductSelection = function() {
    const productSelect = document.getElementById('product_select');
    const quantityInput = document.getElementById('quantity');
    
    if (productSelect && quantityInput) {
        productSelect.addEventListener('change', function() {
            if (this.value) {
                quantityInput.focus();
                quantityInput.select();
            }
        });
        
        // Allow adding product with Enter key in quantity field
        quantityInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                if (typeof addProduct === 'function') {
                    addProduct();
                }
            }
        });
    }
};

// Sales report date range validation
window.validateDateRange = function() {
    const startDate = document.getElementById('start_date');
    const endDate = document.getElementById('end_date');
    
    if (startDate && endDate) {
        startDate.addEventListener('change', function() {
            if (endDate.value && new Date(this.value) > new Date(endDate.value)) {
                alert('Start date cannot be after end date');
                this.value = '';
            }
        });
        
        endDate.addEventListener('change', function() {
            if (startDate.value && new Date(this.value) < new Date(startDate.value)) {
                alert('End date cannot be before start date');
                this.value = '';
            }
        });
    }
};

// Quick search for tables
window.setupTableSearch = function(tableId, searchInputId) {
    const searchInput = document.getElementById(searchInputId);
    const table = document.getElementById(tableId);
    
    if (searchInput && table) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = table.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
};

// Auto-generate bill number (if needed)
window.generateBillNumber = function() {
    const now = new Date();
    const datePart = now.toISOString().slice(0,10).replace(/-/g, '');
    const timePart = now.toTimeString().slice(0,8).replace(/:/g, '');
    const randomPart = Math.floor(Math.random() * 1000).toString().padStart(3, '0');
    return `BILL-${datePart}-${timePart}-${randomPart}`;
};

// Bill calculation functions for new_bill.php
if (typeof addProduct !== 'function') {
    window.billItems = [];

    window.addProduct = function() {
        const productSelect = document.getElementById('product_select');
        const quantityInput = document.getElementById('quantity');
        
        if (!productSelect.value) {
            alert('Please select a product');
            return;
        }
        
        const productId = productSelect.value;
        const productName = productSelect.options[productSelect.selectedIndex].text.split(' - ')[0];
        const unitPrice = parseFloat(productSelect.options[productSelect.selectedIndex].getAttribute('data-price'));
        const stock = parseInt(productSelect.options[productSelect.selectedIndex].getAttribute('data-stock'));
        const unit = productSelect.options[productSelect.selectedIndex].getAttribute('data-unit');
        const quantity = parseInt(quantityInput.value);
        
        if (quantity <= 0) {
            alert('Please enter a valid quantity');
            return;
        }
        
        if (quantity > stock) {
            alert('Insufficient stock! Available: ' + stock);
            return;
        }
        
        // Check if product already exists in bill
        const existingItem = billItems.find(item => item.productId === productId);
        if (existingItem) {
            const newQuantity = existingItem.quantity + quantity;
            if (newQuantity > stock) {
                alert('Total quantity exceeds available stock! Available: ' + stock);
                return;
            }
            existingItem.quantity = newQuantity;
            existingItem.totalPrice = newQuantity * unitPrice;
        } else {
            billItems.push({
                productId: productId,
                productName: productName,
                unitPrice: unitPrice,
                quantity: quantity,
                totalPrice: quantity * unitPrice,
                unit: unit
            });
        }
        
        updateBillTable();
        calculateTotals();
        quantityInput.value = 1;
    };

    window.removeProduct = function(index) {
        billItems.splice(index, 1);
        updateBillTable();
        calculateTotals();
    };

    window.updateBillTable = function() {
        const tbody = document.getElementById('billItems');
        tbody.innerHTML = '';
        
        billItems.forEach((item, index) => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${item.productName}</td>
                <td>${item.quantity} ${item.unit}</td>
                <td>₹${item.unitPrice.toFixed(2)}</td>
                <td>₹${item.totalPrice.toFixed(2)}</td>
                <td>
                    <button type="button" class="btn btn-sm btn-danger" onclick="removeProduct(${index})">Remove</button>
                    <input type="hidden" name="product_id[]" value="${item.productId}">
                    <input type="hidden" name="quantity[]" value="${item.quantity}">
                    <input type="hidden" name="unit_price[]" value="${item.unitPrice}">
                    <input type="hidden" name="total_price[]" value="${item.totalPrice}">
                </td>
            `;
            tbody.appendChild(row);
        });
        
        // Enable/disable create bill button
        const createBillBtn = document.getElementById('createBillBtn');
        if (createBillBtn) {
            createBillBtn.disabled = billItems.length === 0;
        }
    };

    window.calculateTotals = function() {
        const subtotal = billItems.reduce((sum, item) => sum + item.totalPrice, 0);
        const tax = subtotal * 0.05; // 5% tax
        const discount = 0; // Can be extended to add discount functionality
        const grandTotal = subtotal + tax - discount;
        
        // Update hidden inputs
        const subtotalInput = document.getElementById('subtotal');
        const taxInput = document.getElementById('tax_amount');
        const discountInput = document.getElementById('discount_amount');
        const grandTotalInput = document.getElementById('grand_total');
        
        if (subtotalInput) subtotalInput.value = subtotal.toFixed(2);
        if (taxInput) taxInput.value = tax.toFixed(2);
        if (discountInput) discountInput.value = discount.toFixed(2);
        if (grandTotalInput) grandTotalInput.value = grandTotal.toFixed(2);
        
        // Update display
        const subtotalDisplay = document.getElementById('subtotal_display');
        const taxDisplay = document.getElementById('tax_display');
        const discountDisplay = document.getElementById('discount_display');
        const grandTotalDisplay = document.getElementById('grand_total_display');
        
        if (subtotalDisplay) subtotalDisplay.textContent = subtotal.toFixed(2);
        if (taxDisplay) taxDisplay.textContent = tax.toFixed(2);
        if (discountDisplay) discountDisplay.textContent = discount.toFixed(2);
        if (grandTotalDisplay) grandTotalDisplay.textContent = grandTotal.toFixed(2);
    };

    window.clearBill = function() {
        if (confirm('Are you sure you want to clear the current bill?')) {
            billItems = [];
            updateBillTable();
            calculateTotals();
            const customerName = document.getElementById('customer_name');
            const customerPhone = document.getElementById('customer_phone');
            const cashRadio = document.getElementById('cash');
            
            if (customerName) customerName.value = '';
            if (customerPhone) customerPhone.value = '';
            if (cashRadio) cashRadio.checked = true;
        }
    };

    // Initialize bill if on new_bill page
    if (document.getElementById('billItems')) {
        updateBillTable();
        calculateTotals();
    }
}

// Enhanced form validation for specific forms
window.validateProductForm = function() {
    const form = document.querySelector('form[action*="product"]');
    if (form) {
        form.addEventListener('submit', function(e) {
            const price = document.getElementById('unit_price');
            const stock = document.getElementById('stock_quantity');
            
            if (price && parseFloat(price.value) <= 0) {
                e.preventDefault();
                alert('Unit price must be greater than 0');
                price.focus();
                return false;
            }
            
            if (stock && parseInt(stock.value) < 0) {
                e.preventDefault();
                alert('Stock quantity cannot be negative');
                stock.focus();
                return false;
            }
        });
    }
};

// Initialize form validation
document.addEventListener('DOMContentLoaded', function() {
    validateProductForm();
});

// Real-time search for product management
window.setupProductSearch = function() {
    const searchInput = document.getElementById('productSearch');
    const productTable = document.getElementById('productTable');
    
    if (searchInput && productTable) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = productTable.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const productName = row.cells[1].textContent.toLowerCase();
                const category = row.cells[2].textContent.toLowerCase();
                
                if (productName.includes(searchTerm) || category.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
};

// Initialize product search if available
document.addEventListener('DOMContentLoaded', function() {
    setupProductSearch();
});

// Auto-calculate discount if discount field exists
window.setupDiscountCalculation = function() {
    const discountInput = document.getElementById('discount_input');
    if (discountInput) {
        discountInput.addEventListener('input', function() {
            const discount = parseFloat(this.value) || 0;
            const subtotal = parseFloat(document.getElementById('subtotal').value) || 0;
            const tax = subtotal * 0.05;
            const grandTotal = subtotal + tax - discount;
            
            document.getElementById('discount_amount').value = discount.toFixed(2);
            document.getElementById('discount_display').textContent = discount.toFixed(2);
            document.getElementById('grand_total').value = grandTotal.toFixed(2);
            document.getElementById('grand_total_display').textContent = grandTotal.toFixed(2);
        });
    }
};

// Initialize discount calculation
document.addEventListener('DOMContentLoaded', function() {
    setupDiscountCalculation();
});

// Keyboard shortcuts for billing page
window.setupKeyboardShortcuts = function() {
    document.addEventListener('keydown', function(e) {
        // Ctrl + N for new bill (if on billing page)
        if (e.ctrlKey && e.key === 'n' && window.location.href.includes('new_bill')) {
            e.preventDefault();
            clearBill();
        }
        
        // Ctrl + P for print (if on bill details page)
        if (e.ctrlKey && e.key === 'p' && window.location.href.includes('view_bill_details')) {
            e.preventDefault();
            printBill();
        }
        
        // Escape key to clear selection
        if (e.key === 'Escape') {
            const productSelect = document.getElementById('product_select');
            if (productSelect) {
                productSelect.selectedIndex = 0;
            }
        }
    });
};

// Initialize keyboard shortcuts
document.addEventListener('DOMContentLoaded', function() {
    setupKeyboardShortcuts();
});