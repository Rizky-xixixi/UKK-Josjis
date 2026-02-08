 <style>
            .page-content {
                margin-left: 25px;
                margin-right: 25px;
            }
            
            /* Compact Notification Styles */
            .notification-dropdown {
                width: 280px;
            }
            
            .notification-container {
                max-height: 200px;
                overflow-y: auto;
            }
            
            .notification-item {
                padding: 0.4rem 0.6rem;
                border-radius: 4px;
                transition: all 0.15s ease;
                margin-bottom: 0.2rem;
                border-left: 2px solid transparent;
            }
            
            .notification-item.danger {
                border-left-color: #ea5455;
                background-color: #ffeaea;
            }
            
            .notification-item.warning {
                border-left-color: #ff9f43;
                background-color: #fff4e6;
            }
            
            .notification-item:hover {
                background-color: rgba(0,0,0,0.03);
            }
            
            .notification-content {
                display: flex;
                align-items: flex-start;
                gap: 0.5rem;
            }
            
            .notification-icon {
                width: 24px;
                height: 24px;
                border-radius: 6px;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
                font-size: 0.8rem;
            }
            
            .notification-icon.danger {
                background: #ea5455;
                color: white;
            }
            
            .notification-icon.warning {
                background: #ff9f43;
                color: white;
            }
            
            .notification-details {
                flex: 1;
                min-width: 0;
            }
            
            .notification-title {
                font-size: 0.75rem;
                font-weight: 600;
                margin-bottom: 0.1rem;
                color: #2c3e50;
                line-height: 1.2;
            }
            
            .notification-message {
                font-size: 0.7rem;
                color: #5c6873;
                margin-bottom: 0.1rem;
                line-height: 1.2;
            }
            
            .notification-meta {
                display: flex;
                justify-content: space-between;
                align-items: center;
                font-size: 0.65rem;
            }
            
            .notification-time {
                color: #8a94a6;
            }
            
            .notification-action {
                color: #7367f0;
                text-decoration: none;
                font-weight: 500;
                font-size: 0.65rem;
            }
            
            .notification-action:hover {
                text-decoration: underline;
            }
            
            .notification-header {
                padding: 0.5rem 0.75rem;
                border-bottom: 1px solid #e5e9f2;
                background: #f8f9fa;
                font-size: 0.8rem;
            }
            
            .notification-footer {
                padding: 0.4rem 0.75rem;
                border-top: 1px solid #e5e9f2;
                background: #f8f9fa;
                font-size: 0.75rem;
            }
            
            .notification-empty {
                padding: 1.5rem 0.75rem;
                text-align: center;
                color: #8a94a6;
            }
            
            .notification-empty i {
                font-size: 1.8rem;
                margin-bottom: 0.5rem;
                opacity: 0.5;
            }
            
            .notification-empty p {
                font-size: 0.75rem;
                margin-bottom: 0.2rem;
            }
            
            .notification-empty small {
                font-size: 0.65rem;
            }
            
            .notification-pagination {
                padding: 0.4rem 0.6rem;
                border-top: 1px solid #e5e9f2;
                background: #fafbfc;
                font-size: 0.7rem;
            }
            
            .pagination-compact .page-link {
                padding: 0.2rem 0.4rem;
                font-size: 0.7rem;
                line-height: 1;
            }
            
            .pagination-info {
                font-size: 0.7rem;
                color: #6c757d;
            }
            
            #notificationBadge {
                position: absolute;
                top: -5px;
                right: -5px;
                min-width: 16px;
                height: 16px;
                font-size: 0.6rem;
                display: flex;
                align-items: center;
                justify-content: center;
                border: 2px solid #fff;
            }
            
            /* Compact scrollbar */
            .notification-container::-webkit-scrollbar {
                width: 3px;
            }
            
            .notification-container::-webkit-scrollbar-track {
                background: #f1f1f1;
            }
            
            .notification-container::-webkit-scrollbar-thumb {
                background: #c5c5c5;
                border-radius: 1.5px;
            }
            
            /* Loading state */
            .notification-loading {
                padding: 1rem 0.75rem;
                text-align: center;
                font-size: 0.75rem;
            }
            
            .notification-loading .spinner-border-sm {
                width: 0.8rem;
                height: 0.8rem;
            }
        </style>


 <script>
            document.addEventListener('DOMContentLoaded', function() {
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
            });

            // Compact Stock Notification System
            class StockNotification {
                constructor() {
                    this.notificationBadge = document.getElementById('notificationBadge');
                    this.notificationCount = document.getElementById('notificationCount');
                    this.notificationList = document.getElementById('notificationList');
                    this.paginationContainer = document.getElementById('notificationPagination');
                    this.paginationInfo = document.getElementById('paginationInfo');
                    this.paginationControls = document.getElementById('paginationControls');
                    
                    this.currentPage = 1;
                    this.itemsPerPage = 4;
                    this.totalNotifications = 0;
                    this.totalPages = 0;
                    
                    this.init();
                }

                init() {
                    this.loadNotificationBadge();
                    this.setupEventListeners();
                    
                    setInterval(() => {
                        this.loadNotificationBadge();
                    }, 120000);
                }

                setupEventListeners() {
                    const notificationDropdown = document.getElementById('notificationDropdown');
                    if (notificationDropdown) {
                        notificationDropdown.addEventListener('show.bs.dropdown', () => {
                            this.currentPage = 1;
                            this.loadNotifications();
                        });
                    }
                }

                async loadNotificationBadge() {
                    try {
                        const response = await fetch('{{ route("notifications.badge") }}');
                        const data = await response.json();
                        this.updateBadge(data.count);
                    } catch (error) {
                        console.error('Error loading notification badge:', error);
                    }
                }

                async loadNotifications() {
                    try {
                        const response = await fetch('{{ route("notifications.stock") }}');
                        const data = await response.json();
                        
                        this.totalNotifications = data.notifications.length;
                        this.totalPages = Math.ceil(this.totalNotifications / this.itemsPerPage);
                        
                        this.renderNotifications(data.notifications);
                        this.updateBadge(data.count);
                        this.renderPagination();
                    } catch (error) {
                        console.error('Error loading notifications:', error);
                        this.renderError();
                    }
                }

                updateBadge(count) {
                    if (this.notificationBadge) {
                        this.notificationBadge.textContent = count;
                        this.notificationBadge.style.display = count > 0 ? 'inline' : 'none';
                    }
                    
                    if (this.notificationCount) {
                        this.notificationCount.textContent = count;
                    }
                }

                renderNotifications(notifications) {
                    if (!notifications || notifications.length === 0) {
                        this.notificationList.innerHTML = `
                            <div class="notification-empty">
                                <i class="bx bx-check-circle text-success"></i>
                                <p>Tidak ada notifikasi</p>
                                <small>Stok dalam kondisi aman</small>
                            </div>
                        `;
                        this.paginationContainer.classList.add('d-none');
                        return;
                    }

                    const startIndex = (this.currentPage - 1) * this.itemsPerPage;
                    const endIndex = startIndex + this.itemsPerPage;
                    const paginatedNotifications = notifications.slice(startIndex, endIndex);

                    let html = '';
                    paginatedNotifications.forEach(notification => {
                        const typeClass = notification.type === 'danger' ? 'danger' : 'warning';
                        const iconClass = notification.type === 'danger' ? 'bx bx-error-circle' : 'bx bx-error';
                        const title = notification.type === 'danger' ? 'Stok Habis!' : 'Stok Rendah';
                        
                        html += `
                            <div class="notification-item ${typeClass}">
                                <div class="notification-content">
                                    <div class="notification-icon ${typeClass}">
                                        <i class="${iconClass}"></i>
                                    </div>
                                    <div class="notification-details">
                                        <div class="notification-title">${title}</div>
                                        <div class="notification-message">${notification.message}</div>
                                        <div class="notification-meta">
                                            <span class="notification-time">${notification.time}</span>
                                            <a href="/atk-items/${notification.item_id}/stock-management" class="notification-action">
                                                + Stok
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    });

                    this.notificationList.innerHTML = html;
                    this.paginationContainer.classList.remove('d-none');
                }

                renderPagination() {
                    if (this.totalPages <= 1) {
                        this.paginationContainer.classList.add('d-none');
                        return;
                    }

                    const startItem = ((this.currentPage - 1) * this.itemsPerPage) + 1;
                    const endItem = Math.min(this.currentPage * this.itemsPerPage, this.totalNotifications);
                    this.paginationInfo.textContent = `${startItem}-${endItem} dari ${this.totalNotifications}`;

                    let paginationHtml = '';

                    paginationHtml += `
                        <li class="page-item ${this.currentPage === 1 ? 'disabled' : ''}">
                            <a class="page-link" href="javascript:void(0);" onclick="stockNotification.changePage(${this.currentPage - 1})">
                                <i class="bx bx-chevron-left"></i>
                            </a>
                        </li>
                    `;

                    for (let i = 1; i <= this.totalPages; i++) {
                        if (i === 1 || i === this.totalPages || (i >= this.currentPage - 1 && i <= this.currentPage + 1)) {
                            paginationHtml += `
                                <li class="page-item ${this.currentPage === i ? 'active' : ''}">
                                    <a class="page-link" href="javascript:void(0);" onclick="stockNotification.changePage(${i})">${i}</a>
                                </li>
                            `;
                        } else if (i === this.currentPage - 2 || i === this.currentPage + 2) {
                            paginationHtml += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                        }
                    }

                    paginationHtml += `
                        <li class="page-item ${this.currentPage === this.totalPages ? 'disabled' : ''}">
                            <a class="page-link" href="javascript:void(0);" onclick="stockNotification.changePage(${this.currentPage + 1})">
                                <i class="bx bx-chevron-right"></i>
                            </a>
                        </li>
                    `;

                    this.paginationControls.innerHTML = paginationHtml;
                }

                changePage(page) {
                    if (page < 1 || page > this.totalPages) return;
                    this.currentPage = page;
                    this.loadNotifications();
                }

                renderError() {
                    this.notificationList.innerHTML = `
                        <div class="notification-empty">
                            <i class="bx bx-error text-danger"></i>
                            <p>Gagal memuat</p>
                            <button class="btn btn-sm btn-primary mt-1" onclick="stockNotification.loadNotifications()" style="font-size: 0.7rem; padding: 0.2rem 0.5rem;">
                                Coba Lagi
                            </button>
                        </div>
                    `;
                    this.paginationContainer.classList.add('d-none');
                }
            }

            document.addEventListener('DOMContentLoaded', function() {
                window.stockNotification = new StockNotification();
            });
        </script>