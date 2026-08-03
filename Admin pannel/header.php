<?php
// Start output buffering to prevent "headers already sent" errors
ob_start();

session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if user is logged in and has admin access
if(!isset($_SESSION['email'])) {
	header('Location: ../index.php');
	exit();
}

// Get the current page name for highlighting active menu items
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Mess Management System - Admin Panel</title>
	
	<!-- CSS Libraries -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
	<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
	<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.bootstrap5.min.css">
	
	<!-- JavaScript Libraries -->
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
	<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
	<script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
	<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.bootstrap5.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
	<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
	<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
	
	<style>
		:root {
			--primary-color: #007bff;
			--secondary-color: #6c757d;
			--success-color: #28a745;
			--danger-color: #dc3545;
			--warning-color: #ffc107;
			--info-color: #17a2b8;
			--light-color: #f8f9fa;
			--dark-color: #343a40;
		}
		
		body {
			background-color: #f8f9fa;
			font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
			color: #333;
		}
		
		.navbar-brand {
			font-weight: 600;
			font-size: 1.5rem;
			color: white !important;
		}
		
		.navbar-brand i {
			margin-right: 8px;
		}
		
		.navbar {
			background-color: #2c3e50;
			box-shadow: 0 2px 5px rgba(0,0,0,0.1);
		}
		
		.navbar-dark .navbar-nav .nav-link {
			color: rgba(255,255,255,0.8);
			transition: color 0.3s;
			padding: 0.75rem 1rem;
			position: relative;
		}
		
		.navbar-dark .navbar-nav .nav-link:hover,
		.navbar-dark .navbar-nav .nav-link.active {
			color: white;
		}
		
		.navbar-dark .navbar-nav .nav-link.active::after {
			content: '';
			position: absolute;
			bottom: 0;
			left: 50%;
			transform: translateX(-50%);
			width: 30px;
			height: 3px;
			background-color: var(--primary-color);
			border-radius: 3px;
		}
		
		.navbar-dark .navbar-nav .nav-link i {
			margin-right: 6px;
		}
		
		.dropdown-menu {
			border: none;
			box-shadow: 0 3px 12px rgba(0,0,0,0.15);
			border-radius: 0.5rem;
		}
		
		.dropdown-item {
			padding: 0.5rem 1.5rem;
			transition: background-color 0.2s;
		}
		
		.dropdown-item:hover {
			background-color: #f1f5f9;
		}
		
		.dropdown-item i {
			width: 20px;
			text-align: center;
			margin-right: 8px;
			color: var(--primary-color);
		}
		
		.card {
			border: none;
			border-radius: 8px;
			box-shadow: 0 1px 3px rgba(0,0,0,0.12);
			margin-bottom: 20px;
		}
		
		.card-header {
			border-bottom: 1px solid #eee;
			background-color: white;
			padding: 15px 20px;
			font-weight: 600;
		}
		
		.card-body {
			padding: 20px;
		}
		
		.btn {
			border-radius: 5px;
			padding: 0.5rem 1rem;
			font-weight: 500;
		}
		
		.table-responsive {
			border-radius: 8px;
			overflow: hidden;
		}
		
		.table {
			margin-bottom: 0;
		}
		
		.table thead th {
			border-top: 0;
			background-color: #2c3e50;
			color: white;
			font-weight: 500;
		}
		
		@media print {
			.no-print {
				display: none !important;
			}
			.card {
				box-shadow: none !important;
				border: 1px solid #ddd !important;
			}
			body {
				background-color: white !important;
			}
		}
	</style>
</head>
<body>
	<?php 
	if(!isset($_SESSION['email'])) {
		header("Location: ../index.php");
		exit();
	}
	?>
	
	<!-- Main Navigation -->
	<nav class="navbar navbar-expand-lg navbar-dark no-print sticky-top">
		<div class="container-fluid">
			<a class="navbar-brand" href="admin_dashboard.php">
				<i class="fas fa-utensils"></i> Mess Management System
			</a>
			
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
				<span class="navbar-toggler-icon"></span>
			</button>
			
			<div class="collapse navbar-collapse" id="navbarNav">
				<ul class="navbar-nav me-auto">
					<li class="nav-item">
						<a class="nav-link <?php echo $current_page == 'admin_dashboard.php' ? 'active' : ''; ?>" href="admin_dashboard.php">
							<i class="fas fa-home"></i> Dashboard
						</a>
					</li>
					<li class="nav-item">
						<a class="nav-link <?php echo $current_page == 'manage_users.php' ? 'active' : ''; ?>" href="manage_users.php">
							<i class="fas fa-users"></i> Users
						</a>
					</li>
					<li class="nav-item">
						<a class="nav-link <?php echo $current_page == 'manage_menu.php' ? 'active' : ''; ?>" href="manage_menu.php">
							<i class="fas fa-clipboard-list"></i> Menu
						</a>
					</li>
					<li class="nav-item">
						<a class="nav-link <?php echo $current_page == 'manage_attendance.php' || $current_page == 'attendance_reports.php' ? 'active' : ''; ?>" href="manage_attendance.php">
							<i class="fas fa-clipboard-check"></i> Attendance
						</a>
					</li>
					<li class="nav-item">
						<a class="nav-link <?php echo $current_page == 'manage_fees.php' || $current_page == 'add_fees.php' ? 'active' : ''; ?>" href="manage_fees.php">
							<i class="fas fa-money-bill-wave"></i> Fees
						</a>
					</li>
					<li class="nav-item">
						<a class="nav-link <?php echo $current_page == 'manage_stock.php' ? 'active' : ''; ?>" href="manage_stock.php">
							<i class="fas fa-boxes"></i> Stock
						</a>
					</li>
					<li class="nav-item">
						<a class="nav-link <?php echo $current_page == 'reports.php' ? 'active' : ''; ?>" href="reports.php">
							<i class="fas fa-chart-bar"></i> Reports
						</a>
					</li>
				</ul>
				
				<ul class="navbar-nav">
					<li class="nav-item dropdown">
						<a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
							<i class="fas fa-user-circle"></i> Admin
						</a>
						<ul class="dropdown-menu dropdown-menu-end">
							<li>
								<a class="dropdown-item" href="profile.php">
									<i class="fas fa-id-card"></i> Profile
								</a>
							</li>
							<li>
								<a class="dropdown-item" href="change_password.php">
									<i class="fas fa-key"></i> Change Password
								</a>
							</li>
							<li><hr class="dropdown-divider"></li>
							<li>
								<a class="dropdown-item" href="../logout.php">
									<i class="fas fa-sign-out-alt"></i> Logout
								</a>
							</li>
						</ul>
					</li>
				</ul>
			</div>
		</div>
	</nav>
	<!-- End of Navigation -->

	<script>
		// Simple dropdown toggle
		document.addEventListener('DOMContentLoaded', function() {
			// Toggle navigation menu
			const navbarToggleBtn = document.getElementById('navbarToggleBtn');
			const navbarCollapse = document.getElementById('navbarSupportedContent');
			
			navbarToggleBtn.addEventListener('click', function(e) {
				e.preventDefault();
				navbarCollapse.classList.toggle('active');
			});
			
			// Toggle user dropdown
			const userDropdown = document.getElementById('userDropdown');
			const userDropdownMenu = document.getElementById('userDropdownMenu');
			
			userDropdown.addEventListener('click', function(e) {
				e.preventDefault();
				userDropdownMenu.classList.toggle('show');
			});
			
			// Close dropdowns when clicking elsewhere
			document.addEventListener('click', function(e) {
				if (!e.target.closest('#userDropdown') && !e.target.closest('#userDropdownMenu')) {
					if (userDropdownMenu.classList.contains('show')) {
						userDropdownMenu.classList.remove('show');
					}
				}
				
				// Don't close navbar when clicking inside it
				if (!e.target.closest('.navbar-collapse') && !e.target.closest('.navbar-toggler')) {
					if (navbarCollapse.classList.contains('active') && window.innerWidth < 768) {
						navbarCollapse.classList.remove('active');
					}
				}
			});
			
			// Ensure proper display on window resize
			window.addEventListener('resize', function() {
				if (window.innerWidth >= 768) {
					navbarCollapse.classList.remove('active');
					navbarCollapse.style.display = 'flex';
				} else if (!navbarCollapse.classList.contains('active')) {
					navbarCollapse.style.display = 'none';
				}
			});
			
			// Highlight current page in the navbar
			const currentPage = window.location.pathname.split('/').pop();
			const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
			
			navLinks.forEach(link => {
				const href = link.getAttribute('href');
				if (href === currentPage || (currentPage === '' && href === 'admin_dashboard.php')) {
					link.classList.add('active');
					link.parentElement.classList.add('active');
				}
			});
		});
	</script>

<?php
// End output buffering
ob_end_flush();
?>