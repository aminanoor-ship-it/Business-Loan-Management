<?php
/**
 * Credit Sales Management Page
 * Business Loan Management System
 */
$pageTitle = 'Credit Sales';
$isDashboardPage = true;
require_once 'includes/db.php';
require_once 'includes/auth.php';

requireLogin();

$message = '';
$error = '';

function isValidDate($date)
{
    $parsed = DateTime::createFromFormat('Y-m-d', $date);
    return $parsed && $parsed->format('Y-m-d') === $date;
}

// Get customers for dropdown
$stmt = $pdo->query("SELECT id, full_name, phone FROM customers ORDER BY full_name");
$customers = $stmt->fetchAll();
$selected_customer_id = $_GET['customer_id'] ?? '';
$selected_balance = $selected_customer_id ? getCustomerBalance($selected_customer_id) : 0;

// Get products for dropdown
$stmt = $pdo->query("SELECT id, product_name, unit_price FROM products ORDER BY product_name");
$products = $stmt->fetchAll();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action == 'add') {
        $customer_id = $_POST['customer_id'] ?? '';
        $sale_date = $_POST['sale_date'] ?? date('Y-m-d');
        $due_date = !empty($_POST['due_date']) ? $_POST['due_date'] : null;
        $notes = sanitize($_POST['notes'] ?? '');
        $today = date('Y-m-d');

        // Get product details from form
        $product_ids = $_POST['product_id'] ?? [];
        $quantities = $_POST['quantity'] ?? [];
        $unit_prices = $_POST['unit_price'] ?? [];
        $sale_items = [];
        $total_amount = 0;

        foreach ($product_ids as $index => $product_id) {
            if (empty($product_id)) continue;

            $qty = $quantities[$index] ?? 0;
            $price = $unit_prices[$index] ?? 0;

            if (!filter_var($qty, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
                $error = 'Each selected product must have a valid quantity.';
                break;
            }

            if (!is_numeric($price) || $price < 0) {
                $error = 'Each selected product must have a valid unit price.';
                break;
            }

            $subtotal = intval($qty) * floatval($price);
            $total_amount += $subtotal;
            $sale_items[] = [
                'product_id' => $product_id,
                'quantity' => intval($qty),
                'unit_price' => floatval($price),
                'subtotal' => $subtotal
            ];
        }

        if ($error) {
            // Keep the existing validation message.
        } elseif (empty($customer_id)) {
            $error = 'Customer is required';
        } elseif (empty($sale_items)) {
            $error = 'Customer and at least one product are required';
        } elseif (!isValidDate($sale_date)) {
            $error = 'Please enter a valid sale date.';
        } elseif ($sale_date > $today) {
            $error = 'Sale date cannot be in the future.';
        } elseif ($due_date !== null && !isValidDate($due_date)) {
            $error = 'Please enter a valid due date.';
        } elseif ($due_date !== null && $due_date <= $today) {
            $error = 'Due date must be a future date.';
        } elseif ($due_date !== null && $due_date < $sale_date) {
            $error = 'Due date must be later than or equal to the sale date.';
        } else {
            try {
                $pdo->beginTransaction();

                // Insert credit sale
                $stmt = $pdo->prepare("INSERT INTO credit_sales (customer_id, sale_date, total_amount, due_date, notes) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$customer_id, $sale_date, $total_amount, $due_date, $notes]);
                $credit_sale_id = $pdo->lastInsertId();

                // Insert sale items
                foreach ($sale_items as $item) {
                    $stmt = $pdo->prepare("INSERT INTO credit_sale_items (credit_sale_id, product_id, quantity, unit_price, subtotal) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$credit_sale_id, $item['product_id'], $item['quantity'], $item['unit_price'], $item['subtotal']]);
                }

                $pdo->commit();
                $message = 'Credit sale recorded successfully';
            } catch (PDOException $e) {
                $pdo->rollBack();
                $error = 'Failed to add credit sale: ' . $e->getMessage();
            }
        }
    } elseif ($action == 'delete') {
        $id = $_POST['id'] ?? '';

        if (!empty($id)) {
            try {
                $stmt = $pdo->prepare("DELETE FROM credit_sales WHERE id = ?");
                $stmt->execute([$id]);
                $message = 'Credit sale deleted successfully';
            } catch (PDOException $e) {
                $error = 'Failed to delete credit sale';
            }
        }
    }
}

// Get all credit sales
$stmt = $pdo->query("
    SELECT cs.*, c.full_name as customer_name, c.phone as customer_phone
    FROM credit_sales cs
    JOIN customers c ON cs.customer_id = c.id
    ORDER BY cs.sale_date DESC
");
$sales = $stmt->fetchAll();
?>
<?php include 'includes/header.php'; ?>

<?php if ($message): ?>
<div class="alert alert-success" style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
    <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message); ?>
</div>
<?php endif; ?>

<?php if ($error): ?>
<div class="alert alert-danger" style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
</div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-header">
        <h3>New Credit Sale</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="" id="creditSaleForm">
            <input type="hidden" name="action" value="add">
            <div id="dateValidationError" class="alert alert-danger" style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; display: none;"></div>

            <div class="features-grid" style="grid-template-columns: repeat(4, 1fr);">
                <div class="form-group">
                    <label class="form-label">Customer *</label>
                    <select class="form-control form-select" name="customer_id" id="customerSelect" required onchange="loadCustomerBalance(this.value)">
                        <option value="">Select Customer</option>
                        <?php foreach ($customers as $customer): ?>
                        <option value="<?php echo $customer['id']; ?>" <?php echo (string)$customer['id'] === (string)$selected_customer_id ? 'selected' : ''; ?>><?php echo htmlspecialchars($customer['full_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Sale Date *</label>
                    <input type="date" class="form-control" name="sale_date" id="saleDate" value="<?php echo date('Y-m-d'); ?>" max="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Due Date</label>
                    <input type="date" class="form-control" name="due_date" id="dueDate" min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Current Balance</label>
                    <div style="padding: 0.5rem; background: var(--gray-100); border-radius: 8px;">
                        <span id="customerBalance" style="font-weight: 700; color: var(--primary-color);"><?php echo formatCurrency($selected_balance); ?></span>
                    </div>
                </div>
            </div>

            <h4 style="margin-top: 1rem; margin-bottom: 1rem;">Products</h4>

            <div id="itemsContainer">
                <div class="credit-sale-item-row features-grid" style="grid-template-columns: 2fr 1fr 1fr 1fr 0.5fr; align-items: end;">
                    <div class="form-group">
                        <label class="form-label">Product</label>
                        <select class="form-control form-select product-select" name="product_id[]" onchange="updatePrice(this)">
                            <option value="">Select Product</option>
                            <?php foreach ($products as $product): ?>
                            <option value="<?php echo $product['id']; ?>" data-price="<?php echo $product['unit_price']; ?>"><?php echo htmlspecialchars($product['product_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Quantity</label>
                        <input type="number" class="form-control item-quantity" name="quantity[]" value="1" min="1" oninput="updateSubtotal(this)">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Unit Price</label>
                        <input type="number" class="form-control item-price" name="unit_price[]" value="0" step="0.01" min="0" oninput="updateSubtotal(this)">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Subtotal</label>
                        <div class="item-subtotal" style="padding: 0.5rem; background: var(--gray-100); border-radius: 8px; font-weight: 600;">$0.00</div>
                    </div>
                    <div class="form-group">
                        <button type="button" class="btn btn-danger btn-sm" onclick="removeItemRow(this)" style="display: none;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>

            <button type="button" class="btn btn-outline mt-2" onclick="addItemRow()">
                <i class="fas fa-plus"></i> Add Another Item
            </button>

            <div class="features-grid" style="grid-template-columns: repeat(2, 1fr); margin-top: 1rem;">
                <div class="form-group">
                    <label class="form-label">Notes</label>
                    <textarea class="form-control" name="notes" placeholder="Optional notes" rows="2"></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Total Amount</label>
                    <div id="grandTotal" style="font-size: 1.5rem; font-weight: 700; color: var(--primary-color);">$0.00</div>
                    <button type="submit" class="btn btn-primary mt-2">
                        <i class="fas fa-save"></i> Record Credit Sale
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="table-container">
    <table class="table" id="salesTable">
        <thead>
            <tr>
                <th>Date</th>
                <th>Customer</th>
                <th>Phone</th>
                <th>Total Amount</th>
                <th>Due Date</th>
                <th>Notes</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($sales as $sale): ?>
            <tr>
                <td><?php echo date('M d, Y', strtotime($sale['sale_date'])); ?></td>
                <td><?php echo htmlspecialchars($sale['customer_name']); ?></td>
                <td><?php echo htmlspecialchars($sale['customer_phone']); ?></td>
                <td><?php echo formatCurrency($sale['total_amount']); ?></td>
                <td><?php echo $sale['due_date'] ? date('M d, Y', strtotime($sale['due_date'])) : '-'; ?></td>
                <td><?php echo htmlspecialchars($sale['notes'] ?? '-'); ?></td>
                <td>
                    <div class="table-actions">
                        <a href="view_sale.php?id=<?php echo $sale['id']; ?>" class="edit-btn" title="View Details">
                            <i class="fas fa-eye"></i>
                        </a>
                        <button class="delete-btn" onclick="deleteSale(<?php echo $sale['id']; ?>)">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>

            <?php if (empty($sales)): ?>
            <tr>
                <td colspan="7" class="text-center">
                    <div class="empty-state">
                        <i class="fas fa-shopping-cart"></i>
                        <h3>No credit sales yet</h3>
                        <p>Record your first credit sale above</p>
                    </div>
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal-overlay" id="deleteSaleModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Delete Credit Sale</h3>
            <button class="modal-close" onclick="closeModal('deleteSaleModal')">&times;</button>
        </div>
        <form method="POST" action="">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" id="deleteSaleId">
            <div class="modal-body">
                <p>Are you sure you want to delete this credit sale?</p>
                <p class="text-danger">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('deleteSaleModal')">Cancel</button>
                <button type="submit" class="btn btn-danger">Delete</button>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
const productsData = <?php echo json_encode($products, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
const today = '<?php echo date('Y-m-d'); ?>';
const tomorrow = '<?php echo date('Y-m-d', strtotime('+1 day')); ?>';
const creditSaleForm = document.getElementById('creditSaleForm');
const saleDateInput = document.getElementById('saleDate');
const dueDateInput = document.getElementById('dueDate');
const dateValidationError = document.getElementById('dateValidationError');

function escapeHtml(value) {
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function isValidDateString(value) {
    if (!/^\d{4}-\d{2}-\d{2}$/.test(value)) return false;

    const [year, month, day] = value.split('-').map(Number);
    const date = new Date(year, month - 1, day);
    return date.getFullYear() === year && date.getMonth() === month - 1 && date.getDate() === day;
}

function setDateValidationMessage(message) {
    dateValidationError.textContent = message;
    dateValidationError.style.display = message ? 'block' : 'none';
}

function validateCreditSaleDates(showMessage = false) {
    let message = '';
    let invalidInput = null;
    const saleDate = saleDateInput.value;
    const dueDate = dueDateInput.value;

    saleDateInput.setCustomValidity('');
    dueDateInput.setCustomValidity('');

    if (!isValidDateString(saleDate)) {
        message = 'Please enter a valid sale date.';
        invalidInput = saleDateInput;
    } else if (saleDate > today) {
        message = 'Sale date cannot be in the future.';
        invalidInput = saleDateInput;
    } else if (dueDate && !isValidDateString(dueDate)) {
        message = 'Please enter a valid due date.';
        invalidInput = dueDateInput;
    } else if (dueDate && dueDate <= today) {
        message = 'Due date must be a future date.';
        invalidInput = dueDateInput;
    } else if (dueDate && dueDate < saleDate) {
        message = 'Due date must be later than or equal to the sale date.';
        invalidInput = dueDateInput;
    }

    if (invalidInput) {
        invalidInput.setCustomValidity(message);
    }

    if (showMessage || !message) {
        setDateValidationMessage(message);
    }

    return !message;
}

function updateDueDateMinimum() {
    dueDateInput.min = tomorrow;
    validateCreditSaleDates(false);
}

saleDateInput.addEventListener('input', updateDueDateMinimum);
saleDateInput.addEventListener('change', updateDueDateMinimum);
saleDateInput.addEventListener('invalid', () => validateCreditSaleDates(true));
dueDateInput.addEventListener('input', () => validateCreditSaleDates(false));
dueDateInput.addEventListener('change', () => validateCreditSaleDates(false));
dueDateInput.addEventListener('invalid', () => validateCreditSaleDates(true));
creditSaleForm.addEventListener('submit', function(event) {
    if (!validateCreditSaleDates(true)) {
        event.preventDefault();
        event.stopPropagation();
        creditSaleForm.reportValidity();
    }
});

function loadCustomerBalance(customerId) {
    if (!customerId) {
        document.getElementById('customerBalance').textContent = '$0.00';
        return;
    }

    fetch('get_customer_balance.php?id=' + customerId)
        .then(response => response.json())
        .then(data => {
            document.getElementById('customerBalance').textContent = '$' + parseFloat(data.balance || 0).toFixed(2);
        })
        .catch(error => console.error('Error:', error));
}

function addItemRow() {
    const container = document.getElementById('itemsContainer');
    const row = document.createElement('div');
    row.className = 'credit-sale-item-row features-grid';
    row.style.gridTemplateColumns = '2fr 1fr 1fr 1fr 0.5fr';
    row.style.alignItems = 'end';
    row.style.marginTop = '1rem';

    let options = '<option value="">Select Product</option>';
    productsData.forEach(p => {
        options += `<option value="${escapeHtml(p.id)}" data-price="${escapeHtml(p.unit_price)}">${escapeHtml(p.product_name)}</option>`;
    });

    row.innerHTML = `
        <div class="form-group">
            <select class="form-control form-select product-select" name="product_id[]" onchange="updatePrice(this)">
                ${options}
            </select>
        </div>
        <div class="form-group">
            <input type="number" class="form-control item-quantity" name="quantity[]" value="1" min="1" oninput="updateSubtotal(this)">
        </div>
        <div class="form-group">
            <input type="number" class="form-control item-price" name="unit_price[]" value="0" step="0.01" min="0" oninput="updateSubtotal(this)">
        </div>
        <div class="form-group">
            <div class="item-subtotal" style="padding: 0.5rem; background: var(--gray-100); border-radius: 8px; font-weight: 600;">$0.00</div>
        </div>
        <div class="form-group">
            <button type="button" class="btn btn-danger btn-sm" onclick="removeItemRow(this)">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    `;

    container.appendChild(row);
}

function removeItemRow(button) {
    const rows = document.querySelectorAll('.credit-sale-item-row');
    if (rows.length > 1) {
        button.closest('.credit-sale-item-row').remove();
        calculateGrandTotal();
    }
}

function updatePrice(select) {
    const row = select.closest('.credit-sale-item-row');
    const price = select.options[select.selectedIndex]?.dataset?.price || 0;
    row.querySelector('.item-price').value = price;
    updateSubtotal(select);
}

function updateSubtotal(input) {
    const row = input.closest('.credit-sale-item-row');
    const qty = parseFloat(row.querySelector('.item-quantity').value) || 0;
    const price = parseFloat(row.querySelector('.item-price').value) || 0;
    const subtotal = qty * price;
    row.querySelector('.item-subtotal').textContent = '$' + subtotal.toFixed(2);
    calculateGrandTotal();
}

function calculateGrandTotal() {
    const rows = document.querySelectorAll('.credit-sale-item-row');
    let total = 0;
    rows.forEach(row => {
        const qty = parseFloat(row.querySelector('.item-quantity')?.value) || 0;
        const price = parseFloat(row.querySelector('.item-price')?.value) || 0;
        total += qty * price;
    });
    document.getElementById('grandTotal').textContent = '$' + total.toFixed(2);
}

function deleteSale(id) {
    document.getElementById('deleteSaleId').value = id;
    openModal('deleteSaleModal');
}
</script>
