<!doctype html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

		<meta name="description" content="Responsive Bootstrap4 Dashboard Template">
		<meta name="author" content="ParkerThemes">
		<link rel="shortcut icon" href="{{ asset('assetdashboard/img/fav.png') }}" />

		<title>SPK F-AHP DESAKU</title>

		<!-- Common CSS Files -->
		<link rel="stylesheet" href="{{ asset('assetdashboard/css/bootstrap.min.css') }}">
		<link rel="stylesheet" href="{{ asset('assetdashboard/fonts/style.css') }}">
		<link rel="stylesheet" href="{{ asset('assetdashboard/css/main.css') }}">

		<!-- Vendor CSS Files -->
		<link rel="stylesheet" href="{{ asset('assetdashboard/vendor/daterange/daterange.css') }}" />
	</head>

	<body>

		<!-- Loading -->
		<div id="loading-wrapper">
			<div class="spinner-border" role="status">
				<span class="sr-only">Loading...</span>
			</div>
		</div>

		<!-- Page wrapper -->
		<div class="page-wrapper">

			<!-- Sidebar -->
			@include('layout.sidebar')

			<!-- Page content -->
			<div class="page-content">

				<!-- Header -->
				@include('layout.header')

				<!-- Page header -->


				<!-- Main content -->
				<div class="main-container">
					@yield('content')
				</div>
			</div>
		</div>

		<!-- Required JS Files -->
		<script src="{{ asset('assetdashboard/js/jquery.min.js') }}"></script>
		<script src="{{ asset('assetdashboard/js/bootstrap.bundle.min.js') }}"></script>
		<script src="{{ asset('assetdashboard/js/moment.js') }}"></script>

		<!-- Vendor JS -->
		<script src="{{ asset('assetdashboard/vendor/slimscroll/slimscroll.min.js') }}"></script>
		<script src="{{ asset('assetdashboard/vendor/slimscroll/custom-scrollbar.js') }}"></script>
		<script src="{{ asset('assetdashboard/vendor/daterange/daterange.js') }}"></script>
		<script src="{{ asset('assetdashboard/vendor/daterange/custom-daterange.js') }}"></script>
		<script src="{{ asset('assetdashboard/vendor/polyfill/polyfill.min.js') }}"></script>
		<script src="{{ asset('assetdashboard/vendor/apex/apexcharts.min.js') }}"></script>
		<script src="{{ asset('assetdashboard/vendor/apex/admin/visitors.js') }}"></script>
		<script src="{{ asset('assetdashboard/vendor/apex/admin/deals.js') }}"></script>
		<script src="{{ asset('assetdashboard/vendor/apex/admin/income.js') }}"></script>
		<script src="{{ asset('assetdashboard/vendor/apex/admin/customers.js') }}"></script>

        {{-- sweet alert --}}
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

		<!-- Main JS -->
		<script src="{{ asset('assetdashboard/js/main.js') }}"></script>
        @stack('scripts')
	</body>
</html>
