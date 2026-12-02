@extends('layouts.app')

@section('title', 'Data Peserta')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h3 class="mb-1">Data Peserta</h3>
            <p class="text-muted mb-0">Daftar peserta yang telah mendaftar kursus.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle text-center mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Nama Peserta</th>
                            <th>Email</th>
                            <th>No. Telepon</th>
                            <th>Nama Kursus</th>
                            <th>Tanggal Pendaftaran</th>
                            <th>Status</th>

                            @if(auth()->user()->role === 'admin')
                                <th>Aksi</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($enrollments as $enrollment)
                            <tr>
                                <td>
                                    {{ $enrollments->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    @if(
                                        $enrollment->participant &&
                                        $enrollment->participant->photo_path
                                    )
                                        <img
                                            src="{{ asset('storage/' . $enrollment->participant->photo_path) }}"
                                            alt="Foto {{ $enrollment->participant->name }}"
                                            width="55"
                                            height="55"
                                            style="object-fit:cover; border-radius:50%;"
                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                                        <div
                                            style="display:none; width:55px; height:55px; border-radius:50%; background:#eee; align-items:center; justify-content:center; margin:auto;">
                                            👤
                                        </div>
                                    @else
                                        <div
                                            style="width:55px; height:55px; border-radius:50%; background:#eee; display:flex; align-items:center; justify-content:center; margin:auto;">
                                            👤
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    {{ $enrollment->participant->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $enrollment->participant->email ?? '-' }}
                                </td>

                                <td>
                                    {{ $enrollment->participant->phone ?? '-' }}
                                </td>

                                <td>
                                    {{ $enrollment->course->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $enrollment->enrollment_date
                                        ? \Carbon\Carbon::parse($enrollment->enrollment_date)->format('d-m-Y')
                                        : '-' }}
                                </td>

                                <td>
                                    @if($enrollment->status === 'registered')
                                        <span class="badge bg-primary">Terdaftar</span>
                                    @elseif($enrollment->status === 'active')
                                        <span class="badge bg-success">Aktif</span>
                                    @elseif($enrollment->status === 'completed')
                                        <span class="badge bg-info">Selesai</span>
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ ucfirst($enrollment->status) }}
                                        </span>
                                    @endif
                                </td>

                                @if(auth()->user()->role === 'admin')
                                    <td>
                                        @if($enrollment->participant)
                                            <form
                                                action="{{ route('participants.destroy', $enrollment->participant->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus peserta ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            -
                                        @endif
                                    </td>
                                @endif
                            </tr>

                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->role === 'admin' ? 9 : 8 }}"
                                    class="text-center text-muted py-4">
                                    Belum ada data peserta.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="mt-4">
                {{ $enrollments->links() }}
            </div>

        </div>
    </div>

</div>
@endsection