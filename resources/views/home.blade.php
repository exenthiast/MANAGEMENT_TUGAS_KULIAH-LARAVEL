@extends('layouts.app')

@section('title', 'Dashboard Home')

@section('content')
    <div class="app-container">
        <div class="main-content" id="main-content">
            <div class="content-body">
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <div>
                        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
                        <p class="mb-0 text-muted">Selamat datang kembali, {{ $nama_lengkap ?? 'User' }}! Kelola tugas kuliah Anda dengan mudah😘.</p>
                    </div>
                    <a href="{{ route('tambah-tugas') }}" class="btn btn-primary shadow-sm">
                        <i class="fas fa-plus fa-sm me-2"></i> Tambah Tugas
                    </a>
                </div>
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="card card-stats primary">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-xs">Total Tugas</div>
                                        <div class="h5 mb-0">{{ $total }}</div>
                                    </div>
                                    <i class="fas fa-tasks fa-2x text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card card-stats success">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-xs">Tugas Selesai</div>
                                        <div class="h5 mb-0">{{ $selesai }}</div>
                                    </div>
                                    <i class="fas fa-check-circle fa-2x text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card card-stats warning">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-xs">Belum Selesai</div>
                                        <div class="h5 mb-0">{{ $belum }}</div>
                                    </div>
                                    <i class="fas fa-hourglass-half fa-2x text-warning"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card card-stats danger shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs">Mendekati Deadline</div>
                                        <div class="h5 mb-0">{{ $mendekati }}</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-exclamation-circle fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">{{-- Deadline Terdekat --}}
                    <div class="col-xl-6 col-lg-6">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3 d-flex align-items-center justify-content-between">
                                <h6 class="m-0 font-weight-bold text-primary">
                                    <i class="fas fa-clock me-2"></i>Deadline Terdekat
                                </h6>
                                <a href="{{ route('daftar-tugas') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
                            </div>
                            <div class="card-body">
                                @if($deadline->count() > 0)
                                    @foreach($deadline as $row)
                                        <div class="task-item pending shadow-sm p-3 mb-3">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <h6 class="mb-0">{{ $row->nama_tugas }}</h6>
                                                <span class="badge badge-deadline">{{ \Carbon\Carbon::parse($row->deadline)->format('d M Y') }}</span>
                                            </div>
                                            <div class="small text-muted mt-1">{{ $row->nama_mk }}</div>
                                            <div class="mt-2">
                                                <span class="badge bg-warning text-dark">{{ ucfirst($row->status) }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="text-center text-muted py-4">
                                        <i class="fas fa-calendar-check fa-3x mb-3 d-block"></i>
                                        <h6>Tidak ada tugas mendekati deadline</h6>
                                        <p class="mb-0">Anda sedang bebas deadline! 🎉</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Tugas Terbaru --}}
                    <div class="col-xl-6 col-lg-6">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3 d-flex align-items-center justify-content-between">
                                <h6 class="m-0 font-weight-bold text-primary">
                                    <i class="fas fa-plus-circle me-2"></i>Tugas Terbaru
                                </h6>
                                <a href="{{ route('daftar-tugas') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
                            </div>
                            <div class="card-body">
                                @if($terbaru->count() > 0)
                                    @foreach($terbaru as $row)
                                        <div class="task-item {{ $row->status == 'selesai' ? 'completed' : 'pending' }} shadow-sm p-3 mb-3">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <h6 class="mb-0">{{ $row->nama_tugas }}</h6>
                                                <span class="badge badge-deadline">{{ \Carbon\Carbon::parse($row->deadline)->format('d M Y') }}</span>
                                            </div>
                                            <div class="small text-muted mt-1">{{ $row->nama_mk }}</div>
                                            <div class="mt-2">
                                                <span class="badge {{ $row->status == 'selesai' ? 'bg-success text-white' : 'bg-warning text-dark' }}">
                                                    {{ ucfirst($row->status) }}
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="text-center text-muted py-4">
                                        <i class="fas fa-tasks fa-3x mb-3 d-block"></i>
                                        <h6>Belum ada tugas</h6>
                                        <p class="mb-0">Mulai tambahkan tugas pertama Anda!</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection