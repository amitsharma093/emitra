// --- 1. STARTUP ---
document.addEventListener("DOMContentLoaded", function() {
    loadPage('dashboard'); 
});

// --- 2. GLOBAL NAVIGATION ---
function loadPage(pageName) {
    // Active Tab Highlight
    document.querySelectorAll('.nav li').forEach(li => li.classList.remove('active'));
    let activeLink = document.querySelector(`li[onclick="loadPage('${pageName}')"]`);
    if(activeLink) activeLink.classList.add('active');

    // Fetch Page Content
    fetch(`pages/${pageName}.php`)
        .then(response => response.text())
        .then(html => {
            updateContent(html);
            
            // MOBILE FIX: Page load hone ke baad sidebar apne aap band ho jaye
            if(window.innerWidth <= 768) {
                let sidebar = document.querySelector('.sidebar');
                if(sidebar) sidebar.classList.remove('active');
            }
        });
}

// Helper Function: Update HTML & Re-run Scripts
function updateContent(html) {
    let contentArea = document.getElementById('content-area');
    contentArea.innerHTML = html;
    
    let scripts = contentArea.querySelectorAll("script");
    scripts.forEach(oldScript => {
        let newScript = document.createElement("script");
        newScript.textContent = oldScript.textContent;
        document.body.appendChild(newScript);
    });
}

// --- 3. MOBILE SIDEBAR TOGGLE ---
function toggleSidebar() {
    let sidebar = document.querySelector('.sidebar');
    if(sidebar) {
        sidebar.classList.toggle('active');
    }
}

// --- 4. FORM HANDLING & RECEIPT LOGIC (MAIN PART) ---
document.addEventListener('submit', function(e) {

    // CASE A: DATA ENTRY FORMS (Recharge, Utility, etc.) -> SHOW RECEIPT
    if (e.target.classList.contains('ajax-form')) {
        e.preventDefault();
        const form = e.target;
        const btn = form.querySelector('.btn-save');
        const oldText = btn.innerHTML;
        
        btn.innerHTML = 'Processing...';
        btn.disabled = true;

        const formData = new FormData(form);
        
        fetch(form.action, { method: 'POST', body: formData })
        .then(r => r.text())
        .then(msg => {
            // Reset Button
            btn.innerHTML = oldText;
            btn.disabled = false;
            form.reset();

            // 1. Prepare Data for Receipt
            // Koshish karein ki Page ke Title (H2) se Service ka naam lein
            let serviceName = 'Service';
            let titleEl = document.querySelector('h2');
            if(titleEl) serviceName = titleEl.innerText.split(' ')[0]; // e.g. "Recharge" from "Recharge Portal"

            let receiptData = {
                service: serviceName,
                amount: formData.get('amount') || '0',
                number: formData.get('customer_id') || formData.get('mobile') || formData.get('k_number') || formData.get('account_no') || '-',
                operator: formData.get('operator') || formData.get('type') || formData.get('service_provider') || '-'
            };

            // 2. Open Receipt Modal
            openReceipt(receiptData);
        });
    }

    // CASE B: REPORT FILTER FORM (No Receipt, No Reload)
    if (e.target.classList.contains('report-filter-form')) {
        e.preventDefault();
        const form = e.target;
        const btn = form.querySelector('button[type="submit"]');
        
        if(btn) btn.innerHTML = 'Loading...';
        
        const formData = new FormData(form);

        fetch('pages/reports.php', { method: 'POST', body: formData })
        .then(r => r.text())
        .then(html => {
            updateContent(html);
        });
    }
});

// --- 5. RECEIPT FUNCTIONS ---
function openReceipt(data) {
    // Current Date & Time
    let now = new Date();
    document.getElementById('r_date').innerText = now.toLocaleDateString() + ' ' + now.toLocaleTimeString();
    
    // Fake Transaction ID
    document.getElementById('r_id').innerText = 'TXN' + Math.floor(Math.random() * 10000000);
    
    // Fill Data
    document.getElementById('r_service').innerText = data.service;
    document.getElementById('r_number').innerText = data.number;
    document.getElementById('r_operator').innerText = data.operator;
    document.getElementById('r_amount').innerText = "₹ " + data.amount;
    
    // Show Modal
    document.getElementById('receiptModal').style.display = 'flex';
}

function closeReceipt() {
    document.getElementById('receiptModal').style.display = 'none';
    
    // Refresh List (Taaki nayi entry table me dikhe)
    let activeLi = document.querySelector('.nav li.active');
    if(activeLi) {
        let activePage = activeLi.getAttribute('onclick').match(/'([^']+)'/)[1];
        loadPage(activePage);
    }
}

// --- 6. DELETE & EDIT FUNCTIONS ---
function deleteRecord(id, table, page) {
    if(confirm("Are you sure you want to delete this?")) {
        let fd = new FormData();
        fd.append('id', id);
        fd.append('table', table);

        fetch('ajax/delete_record.php', { method: 'POST', body: fd })
        .then(r => r.text())
        .then(res => {
            if(res.trim() === 'success') {
                loadPage(page);
            } else {
                alert("Failed to delete.");
            }
        });
    }
}

function fillForm(dataJson) {
    try {
        let data = typeof dataJson === 'string' ? JSON.parse(dataJson) : dataJson;
        
        for (let key in data) {
            let input = document.querySelector(`[name="${key}"]`);
            if(input) input.value = data[key];
        }
        
        let idInput = document.getElementById('edit_id');
        if(idInput) idInput.value = data.id;

        let btn = document.querySelector('.btn-save');
        if(btn) {
            btn.innerHTML = 'Update Record';
            // btn.style.background = "#ea580c"; // Optional Color Change
        }
        
        let formCard = document.querySelector('.form-card');
        if(formCard) formCard.scrollIntoView({ behavior: 'smooth' });

    } catch(e) {
        console.error("Edit Error:", e);
    }
}

// --- 7. RECHARGE PLANS DATA ---
const planData = {
  "operators": {
    "JIO": [
      { "price": 299, "validity": "28 Days", "data": "1.5GB/Day" },
      { "price": 666, "validity": "84 Days", "data": "1.5GB/Day" },
      { "price": 2999, "validity": "365 Days", "data": "2.5GB/Day" }
    ],
    "AIRTEL": [
      { "price": 299, "validity": "28 Days", "data": "1.5GB/Day" },
      { "price": 719, "validity": "84 Days", "data": "1.5GB/Day" }
    ],
    "VI": [
      { "price": 299, "validity": "28 Days", "data": "1.5GB/Day" },
      { "price": 719, "validity": "84 Days", "data": "1.5GB/Day" }
    ],
    "BSNL": [
      { "price": 199, "validity": "28 Days", "data": "2GB/Day" },
      { "price": 997, "validity": "160 Days", "data": "2GB/Day" }
    ]
  }
};

function loadPlans() {
    let op = document.getElementById('operator_select').value;
    let list = document.getElementById('plan_select');
    list.innerHTML = '<option value="">-- Select Plan --</option>';
    
    if(planData.operators[op]) {
        planData.operators[op].forEach(plan => {
            let opt = document.createElement('option');
            opt.value = plan.price;
            opt.innerHTML = `₹${plan.price} - ${plan.data} (${plan.validity})`;
            list.appendChild(opt);
        });
    }
}

function setAmount() {
    let amt = document.getElementById('plan_select').value;
    document.getElementById('amount_field').value = amt;
}