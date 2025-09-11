@extends('layouts.app')

@section('title', 'Daftar Tugas')

@section('content')
<div class="schedule-card">
    <h2 class="text-center mb-4">Daftar Tugas</h2>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Mata Kuliah</th>
                    <th>Jenis</th>
                    <th>Deskripsi</th>
                    <th>Deadline</th>
                    <th>Status</th>
                    <th class="action-column">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tugas as $index => $row)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $row->nama_mk }}</td>
                        <td>
                            @php
                                $badgeClass = match(strtolower($row->jenis)) {
                                    'praktikum' => 'badge-praktikum',
                                    'seminar' => 'badge-seminar',
                                    default => 'badge-teori'
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ ucfirst($row->jenis) }}</span>
                        </td>
                        <td>{{ $row->deskripsi }}</td>
                        <td>{{ $row->deadline }}</td>
                        <td class="
                            @if(strtolower($row->status) === 'selesai') status-completed
                            @elseif(strtolower($row->status) === 'belum selesai') status-pending
                            @elseif(strtolower($row->status) === 'terlambat') status-overdue
                            @endif
                        ">
                            {{ ucfirst($row->status) }}
                        </td>
                        <td class="action-column">
                            <a href="{{ route('tugas.edit', $row->id) }}" class="btn-action btn-edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('tugas.destroy', $row->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action btn-delete" onclick="return confirm('Yakin hapus tugas ini?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Tidak ada tugas ditemukan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
