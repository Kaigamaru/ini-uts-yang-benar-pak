document.addEventListener('DOMContentLoaded', function() {
    // Toggle sidebar on mobile
    const toggleSidebar = document.querySelector('.toggle-sidebar');
    const sidebar = document.querySelector('.sidebar');
    const mainContent = document.querySelector('.main-content');
    
    if (toggleSidebar) {
        toggleSidebar.addEventListener('click', function() {
            sidebar.classList.toggle('active');
            mainContent.classList.toggle('active');
        });
    }
    
    // Toggle submenu
    const menuItems = document.querySelectorAll('.sidebar-nav ul li a[data-toggle="collapse"]');
    
    menuItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            
            const submenuId = this.getAttribute('href');
            const submenu = document.querySelector(submenuId);
            
            // Close other open submenus
            document.querySelectorAll('.sidebar-nav ul ul.show').forEach(openSubmenu => {
                if (openSubmenu.id !== submenuId.substring(1)) {
                    openSubmenu.classList.remove('show');
                    const parentLink = document.querySelector(`a[href="#${openSubmenu.id}"]`);
                    parentLink.classList.remove('active');
                    parentLink.classList.add('collapsed');
                }
            });
            
            // Toggle current submenu
            submenu.classList.toggle('show');
            this.classList.toggle('active');
            this.classList.toggle('collapsed');
        });
    });
    
    // Login form submission
    const loginForm = document.getElementById('loginForm');
    
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            
            // Simple validation
            if (username === 'admin' && password === 'password') {
                window.location.href = 'dashboard.html';
            } else {
                alert('Username atau password salah!');
            }
        });
    }
    
    // User profile dropdown
    const userProfile = document.querySelector('.user-profile');
    
    if (userProfile) {
        userProfile.addEventListener('click', function(e) {
            e.stopPropagation();
            const dropdown = this.querySelector('.dropdown-menu');
            dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
        });
    }
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function() {
        const dropdowns = document.querySelectorAll('.dropdown-menu');
        dropdowns.forEach(dropdown => {
            dropdown.style.display = 'none';
        });
    });
    
    // Prevent dropdown from closing when clicking inside
    const dropdowns = document.querySelectorAll('.dropdown-menu');
    dropdowns.forEach(dropdown => {
        dropdown.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    });
    
    // Form validation for admin pages
    const forms = document.querySelectorAll('form:not(#loginForm)');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            let valid = true;
            const inputs = this.querySelectorAll('input[required], textarea[required], select[required]');
            
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    valid = false;
                    input.classList.add('is-invalid');
                } else {
                    input.classList.remove('is-invalid');
                }
            });
            
            if (!valid) {
                e.preventDefault();
                alert('Harap lengkapi semua field yang wajib diisi!');
            }
        });
    });
    
    // Image preview for file uploads
    const fileInputs = document.querySelectorAll('input[type="file"]');
    
    fileInputs.forEach(input => {
        input.addEventListener('change', function() {
            const previewId = this.getAttribute('data-preview');
            if (!previewId) return;
            
            const preview = document.getElementById(previewId);
            const file = this.files[0];
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
            
            if (file) {
                reader.readAsDataURL(file);
            }
        });
    });
    
    // Tab functionality
    const tabLinks = document.querySelectorAll('[data-tab]');
    
    tabLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const tabId = this.getAttribute('data-tab');
            const tabContent = document.getElementById(tabId);
            const tabParent = this.closest('.tabs');
            
            // Hide all tab contents
            tabParent.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            
            // Deactivate all tab links
            tabParent.querySelectorAll('[data-tab]').forEach(tabLink => {
                tabLink.classList.remove('active');
            });
            
            // Show current tab content
            tabContent.classList.add('active');
            this.classList.add('active');
        });
    });
    
    // Initialize first tab as active
    const firstTabs = document.querySelectorAll('.tabs');
    firstTabs.forEach(tabContainer => {
        const firstTabLink = tabContainer.querySelector('[data-tab]');
        const firstTabId = firstTabLink.getAttribute('data-tab');
        const firstTabContent = document.getElementById(firstTabId);
        
        firstTabLink.classList.add('active');
        firstTabContent.classList.add('active');
    });
    
    // Confirm before delete
    const deleteButtons = document.querySelectorAll('.delete-btn');
    
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Apakah Anda yakin ingin menghapus item ini?')) {
                e.preventDefault();
            }
        });
    });
});