@extends('layouts.admin')

@section('title', 'Pengumuman')

@section('content')
    <div class="admin-topbar">
        <h1>Manajemen Pengumuman</h1>
        <div class="admin-topbar-actions">
            <a href="{{ route('announcements.create') }}" class="btn btn-primary">
                <i class="fas fa-plus-circle"></i> Buat Pengumuman
            </a>
        </div>
    </div>

    <!-- Filter -->
    <div style="background: white; border-radius: 12px; padding: 20px; margin-bottom: 24px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
        <form id="filterForm" class="row g-3">
            <div class="col-md-6">
                <input type="text" class="form-control" id="searchInput" placeholder="Cari pengumuman...">
            </div>
            <div class="col-md-3">
                <select class="form-select" id="targetFilter">
                    <option value="">Semua Target</option>
                    <option value="all">Semua User</option>
                    <option value="mahasiswa">Hanya Mahasiswa</option>
                    <option value="dosen">Hanya Dosen</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select" id="statusFilter">
                    <option value="">Semua Status</option>
                    <option value="published">Dipublikasikan</option>
                    <option value="draft">Draf</option>
                    <option value="archived">Diarsipkan</option>
                </select>
            </div>
        </form>
    </div>

    <!-- Announcements List -->
    <div id="announcementsContainer" style="display: flex; flex-direction: column; gap: 16px;">
        @forelse($announcements as $announcement)
            <div class="announcement-card" style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 12px;">
                    <div>
                        <h4 style="margin: 0 0 8px 0; font-size: 16px; font-weight: 700;">{{ $announcement->title }}</h4>
                        <div style="font-size: 12px; color: #94a3b8;">
                            <i class="fas fa-calendar"></i> {{ $announcement->start_date->format('d M Y') }}
                            @if($announcement->end_date)
                                - {{ $announcement->end_date->format('d M Y') }}
                            @endif
                        </div>
                    </div>
                    <div style="display: flex; gap: 8px;">
                        @if($announcement->is_important)
                            <span class="badge" style="background: #fecaca; color: #7f1d1d;">
                                <i class="fas fa-star"></i> Penting
                            </span>
                        @endif
                        <span class="badge" style="background: {{ $announcement->status === 'published' ? '#d1fae5' : ($announcement->status === 'draft' ? '#fef3c7' : '#e5e7eb') }}; color: {{ $announcement->status === 'published' ? '#065f46' : ($announcement->status === 'draft' ? '#78350f' : '#374151') }};">
                            <i class="fas fa-{{ $announcement->status === 'published' ? 'check' : 'clock' }}"></i> 
                            {{ ucfirst($announcement->status) }}
                        </span>
                        <span class="badge" style="background: #dbeafe; color: #0c4a6e;">
                            {{ ucfirst($announcement->target_role === 'all' ? 'Semua User' : $announcement->target_role) }}
                        </span>
                    </div>
                </div>
                <p style="margin: 0 0 16px 0; color: #64748b; font-size: 14px;">
                    {{ Str::limit($announcement->content, 150) }}
                </p>
                <div style="display: flex; gap: 8px;">
                    <a href="{{ route('announcements.edit', $announcement->id) }}" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <button class="btn btn-sm btn-outline-danger" onclick="deleteAnnouncement({{ $announcement->id }})">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </div>
            </div>
        @empty
            <div style="text-align: center; padding: 40px; background: white; border-radius: 12px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
                <i class="fas fa-inbox" style="font-size: 48px; color: #cbd5e1; margin-bottom: 16px; display: block;"></i>
                <p style="color: #94a3b8; font-size: 16px;">Tidak ada pengumuman</p>
            </div>
        @endforelse
    </div>

    @if($announcements->hasPages())
        <div style="margin-top: 24px; display: flex; justify-content: center;">
            {{ $announcements->links('pagination::bootstrap-4') }}
        </div>
    @endif

    <script>
        // Setup CSRF token
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Delete announcement
        function deleteAnnouncement(id) {
            if (confirm('Apakah Anda yakin ingin menghapus pengumuman ini?')) {
                $.ajax({
                    url: `/announcements/${id}`,
                    type: 'DELETE',
                    success: function(response) {
                        if (response.success) {
                            alert('Pengumuman berhasil dihapus');
                            location.reload();
                        }
                    },
                    error: function(xhr) {
                        alert('Gagal menghapus pengumuman');
                    }
                });
            }
        }

        // Filter announcements
        $('#searchInput, #targetFilter, #statusFilter').on('change keyup', function() {
            const searchTerm = $('#searchInput').val().toLowerCase();
            const targetFilter = $('#targetFilter').val();
            const statusFilter = $('#statusFilter').val();

            $('.announcement-card').each(function() {
                let show = true;
                
                // Check search
                if (searchTerm) {
                    const title = $(this).find('h4').text().toLowerCase();
                    const content = $(this).find('p').text().toLowerCase();
                    show = title.includes(searchTerm) || content.includes(searchTerm);
                }

                // Check target filter
                if (show && targetFilter) {
                    const target = $(this).find('.badge:nth-child(2)').text().toLowerCase();
                    show = target.includes(targetFilter === 'all' ? 'semua' : targetFilter);
                }

                // Check status filter
                if (show && statusFilter) {
                    const status = $(this).find('.badge').text().toLowerCase();
                    show = status.includes(statusFilter);
                }

                $(this).toggle(show);
            });
        });
    </script>
@endsection
