@extends('layout.app')

@section('content')
<div class="page-header">
					<ol class="breadcrumb">
						<li class="breadcrumb-item">Home</li>
						<li class="breadcrumb-item active">Data Kriteria</li>
					</ol>

</div>

<div class="row gutters">
	<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">

		<div class="card">
			<div class="card-body">

				{{-- Tombol Tambah Data --}}
				<div class="mb-3 d-flex justify-content-between">
					<h5 class="mb-0">Data Kriteria</h5>
					<div>
						<a href="#" class="btn btn-success me-2">
							<i class="icon-plus"></i> Tambah Data
						</a>
						<a href="#" class="btn btn-secondary">
							<i class="icon-upload"></i> Tambah Data via Excel
						</a>
					</div>
				</div>

				{{-- Tabel Data --}}
				<div class="table-responsive">
					<table class="table table-bordered table-striped">
						<thead>
							<tr>
								<th>No</th>
								<th>Kode</th>
								<th>Nama Kriteria</th>
								<th>Aksi</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td>1</td>
								<td>K1</td>
								<td>Pendapatan</td>
								<td>
									<a href="#" class="btn btn-primary">Edit</a>
									<a href="#" class="btn btn-danger">Delete</a>
								</td>
							</tr>
							<tr>
								<td>2</td>
								<td>K2</td>
								<td>Usia</td>
								<td>
									<a href="#" class="btn btn-primary">Edit</a>
									<a href="#" class="btn btn-danger">Delete</a>
								</td>
							</tr>
							<tr>
								<td>3</td>
								<td>K3</td>
								<td>Pekerjaan</td>
								<td>
									<a href="#" class="btn btn-primary">Edit</a>
									<a href="#" class="btn btn-danger">Delete</a>
								</td>
							</tr>
						</tbody>
					</table>
				</div>

			</div>
		</div>

	</div>
</div>
@endsection
