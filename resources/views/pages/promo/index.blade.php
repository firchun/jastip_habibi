{{-- Extends layout --}}
@extends('layout.default')

{{-- Content --}}
@section('content')

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Gagal menyimpan promo:</strong>
            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card card-custom">
        <div class="card-header flex-wrap border-0 pt-6 pb-0">
            <div class="card-title">
                <h3 class="card-label">
                    Manajemen Promo
                    <div class="text-muted pt-2 font-size-sm">
                        Promo berdasarkan berat tertentu — hanya digunakan oleh Admin saat input barang dan tampil ke pelanggan.
                    </div>
                </h3>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-primary font-weight-bolder" data-toggle="modal" data-target="#addPromoModal">
                    <i class="la la-plus"></i> Tambah Promo
                </button>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="promoTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Promo</th>
                            <th>Potongan</th>
                            <th>Syarat Berat</th>
                            <th>Jalur</th>
                            <th>Periode</th>
                            <th>Kuota</th>
                            <th>Publik</th>
                            <th>Status</th>
                            <th style="min-width: 140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($promos as $idx => $promo)
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td>
                                    <strong>{{ $promo->name }}</strong>
                                    @if($promo->description)
                                        <div class="text-muted font-size-sm">{{ $promo->description }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if($promo->discount_type === 'percent')
                                        <span class="label label-lg label-light-success label-inline font-weight-bold">
                                            {{ $promo->discount_value }}%
                                        </span>
                                        @if($promo->max_discount)
                                            <div class="text-muted font-size-xs mt-1">Maks. Rp {{ number_format($promo->max_discount, 0, ',', '.') }}</div>
                                        @endif
                                    @else
                                        <span class="label label-lg label-light-primary label-inline font-weight-bold">
                                            Rp {{ number_format($promo->discount_value, 0, ',', '.') }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="font-weight-bold">{{ $promo->weight_label }}</span>
                                </td>
                                <td>{{ $promo->transport_label }}</td>
                                <td class="font-size-sm">
                                    @if($promo->start_date || $promo->end_date)
                                        {{ $promo->start_date ?? 'Sekarang' }} s/d {{ $promo->end_date ?? 'Seterusnya' }}
                                    @else
                                        <span class="text-muted">Tanpa batas</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $promo->used_count }} / {{ $promo->quota ?? '∞' }}
                                </td>
                                <td>
                                    @if($promo->show_on_public)
                                        <span class="label label-light-info label-inline">Tampil</span>
                                    @else
                                        <span class="label label-light-dark label-inline">Tersembunyi</span>
                                    @endif
                                </td>
                                <td>
                                    @if($promo->isCurrentlyActive())
                                        <span class="label label-success label-inline font-weight-bold">Aktif</span>
                                    @elseif(!$promo->is_active)
                                        <span class="label label-danger label-inline font-weight-bold">Nonaktif</span>
                                    @else
                                        <span class="label label-warning label-inline font-weight-bold">Habis / Berakhir</span>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('promo.toggle', $promo->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-clean btn-icon" title="{{ $promo->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                            <i class="la {{ $promo->is_active ? 'la-toggle-on text-success' : 'la-toggle-off text-muted' }} icon-lg"></i>
                                        </button>
                                    </form>

                                    <button type="button" class="btn btn-sm btn-clean btn-icon btn-edit-promo" title="Edit"
                                        data-id="{{ $promo->id }}"
                                        data-name="{{ $promo->name }}"
                                        data-description="{{ $promo->description }}"
                                        data-discount_type="{{ $promo->discount_type }}"
                                        data-discount_value="{{ $promo->discount_value }}"
                                        data-max_discount="{{ $promo->max_discount }}"
                                        data-min_weight="{{ $promo->min_weight }}"
                                        data-max_weight="{{ $promo->max_weight }}"
                                        data-transportation_type="{{ $promo->transportation_type }}"
                                        data-quota="{{ $promo->quota }}"
                                        data-start_date="{{ $promo->start_date }}"
                                        data-end_date="{{ $promo->end_date }}"
                                        data-is_active="{{ $promo->is_active ? 1 : 0 }}"
                                        data-show_on_public="{{ $promo->show_on_public ? 1 : 0 }}">
                                        <i class="la la-edit text-primary"></i>
                                    </button>

                                    <form action="{{ route('promo.destroy', $promo->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus promo ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-clean btn-icon" title="Hapus">
                                            <i class="la la-trash text-danger"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-5">Belum ada data promo. Klik "Tambah Promo" untuk membuat promo baru.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Promo -->
    <div class="modal fade" id="addPromoModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form action="{{ route('promo.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Promo Baru</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <i aria-hidden="true" class="ki ki-close"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12 form-group">
                                <label>Nama Promo <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" placeholder="Contoh: Promo Udara Hemat ≥ 2 Kg" required>
                            </div>
                            <div class="col-md-12 form-group">
                                <label>Deskripsi / Keterangan Singkat</label>
                                <textarea name="description" class="form-control" rows="2" placeholder="Contoh: Potongan ongkir otomatis untuk pengiriman udara mulai 2 Kg."></textarea>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Jenis Potongan <span class="text-danger">*</span></label>
                                <select name="discount_type" class="form-control">
                                    <option value="percent" selected>Persen (%)</option>
                                    <option value="fixed">Nominal (Rp)</option>
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Nilai Potongan <span class="text-danger">*</span></label>
                                <input type="number" name="discount_value" class="form-control" min="1" placeholder="Misal: 10 (untuk 10%)" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Maksimal Potongan (Rp)</label>
                                <input type="number" name="max_discount" class="form-control" min="0" placeholder="Opsional (untuk %)">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Minimal Berat (Kg) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" name="min_weight" class="form-control" min="0" value="1" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Maksimal Berat (Kg)</label>
                                <input type="number" step="0.01" name="max_weight" class="form-control" min="0" placeholder="Kosongkan jika tanpa batas">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Jalur Pengiriman</label>
                                <select name="transportation_type" class="form-control">
                                    <option value="">Semua Jalur</option>
                                    <option value="1">Udara</option>
                                    <option value="2">Laut</option>
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Tanggal Mulai</label>
                                <input type="date" name="start_date" class="form-control">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Tanggal Berakhir</label>
                                <input type="date" name="end_date" class="form-control">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Kuota Pemakaian</label>
                                <input type="number" name="quota" class="form-control" min="1" placeholder="Kosongkan jika tanpa batas">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="checkbox">
                                    <input type="checkbox" name="is_active" value="1" checked>
                                    <span></span> &nbsp;Promo Aktif
                                </label>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="checkbox">
                                    <input type="checkbox" name="show_on_public" value="1" checked>
                                    <span></span> &nbsp;Tampilkan di Halaman Customer (Tanpa Login)
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary font-weight-bold">Simpan Promo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Promo -->
    <div class="modal fade" id="editPromoModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form id="editPromoForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Promo</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <i aria-hidden="true" class="ki ki-close"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12 form-group">
                                <label>Nama Promo <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="edit_name" class="form-control" required>
                            </div>
                            <div class="col-md-12 form-group">
                                <label>Deskripsi / Keterangan Singkat</label>
                                <textarea name="description" id="edit_description" class="form-control" rows="2"></textarea>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Jenis Potongan <span class="text-danger">*</span></label>
                                <select name="discount_type" id="edit_discount_type" class="form-control">
                                    <option value="percent">Persen (%)</option>
                                    <option value="fixed">Nominal (Rp)</option>
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Nilai Potongan <span class="text-danger">*</span></label>
                                <input type="number" name="discount_value" id="edit_discount_value" class="form-control" min="1" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Maksimal Potongan (Rp)</label>
                                <input type="number" name="max_discount" id="edit_max_discount" class="form-control" min="0">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Minimal Berat (Kg) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" name="min_weight" id="edit_min_weight" class="form-control" min="0" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Maksimal Berat (Kg)</label>
                                <input type="number" step="0.01" name="max_weight" id="edit_max_weight" class="form-control" min="0">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Jalur Pengiriman</label>
                                <select name="transportation_type" id="edit_transportation_type" class="form-control">
                                    <option value="">Semua Jalur</option>
                                    <option value="1">Udara</option>
                                    <option value="2">Laut</option>
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Tanggal Mulai</label>
                                <input type="date" name="start_date" id="edit_start_date" class="form-control">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Tanggal Berakhir</label>
                                <input type="date" name="end_date" id="edit_end_date" class="form-control">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Kuota Pemakaian</label>
                                <input type="number" name="quota" id="edit_quota" class="form-control" min="1">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="checkbox">
                                    <input type="checkbox" name="is_active" id="edit_is_active" value="1">
                                    <span></span> &nbsp;Promo Aktif
                                </label>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="checkbox">
                                    <input type="checkbox" name="show_on_public" id="edit_show_on_public" value="1">
                                    <span></span> &nbsp;Tampilkan di Halaman Customer (Tanpa Login)
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary font-weight-bold">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        $(document).on('click', '.btn-edit-promo', function () {
            var btn = $(this);
            var id = btn.data('id');
            $('#editPromoForm').attr('action', '{{ url("promo") }}/' + id);
            $('#edit_name').val(btn.data('name'));
            $('#edit_description').val(btn.data('description'));
            $('#edit_discount_type').val(btn.data('discount_type'));
            $('#edit_discount_value').val(btn.data('discount_value'));
            $('#edit_max_discount').val(btn.data('max_discount'));
            $('#edit_min_weight').val(btn.data('min_weight'));
            $('#edit_max_weight').val(btn.data('max_weight'));
            $('#edit_transportation_type').val(btn.data('transportation_type'));
            $('#edit_quota').val(btn.data('quota'));
            $('#edit_start_date').val(btn.data('start_date'));
            $('#edit_end_date').val(btn.data('end_date'));
            $('#edit_is_active').prop('checked', btn.data('is_active') == 1);
            $('#edit_show_on_public').prop('checked', btn.data('show_on_public') == 1);
            $('#editPromoModal').modal('show');
        });
    </script>
@endsection
