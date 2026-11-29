@extends('layout.main')

@section('content')
    <x-breadcrumb :values="[__('menu.transaction.menu'), __('menu.transaction.incoming_letter'), __('menu.general.create')]">
    </x-breadcrumb>

    <div class="card mb-4">
        <form action="{{ route('transaction.incoming.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body row">
                <input type="hidden" name="type" value="incoming">
                <div class="col-sm-12 col-12 col-md-6 col-lg-4">
                    <x-input-form name="reference_number" :label="__('model.letter.reference_number')" />
                </div>
                <div class="col-sm-12 col-12 col-md-6 col-lg-4">
                    <x-input-form name="from" :label="__('model.letter.from')" />
                </div>
                <div class="col-sm-12 col-12 col-md-6 col-lg-4">
                    <x-input-form name="agenda_number" :label="__('model.letter.agenda_number')" />
                </div>
                <div class="col-sm-12 col-12 col-md-6 col-lg-6">
                    <x-input-form name="letter_date" :label="__('model.letter.letter_date')" type="date" />
                </div>
                <div class="col-sm-12 col-12 col-md-6 col-lg-6">
                    <x-input-form name="received_date" :label="__('model.letter.received_date')" type="date" />
                </div>
                <div class="col-sm-12 col-12 col-md-12 col-lg-12">
                    <x-input-textarea-form name="description" :label="__('model.letter.description')" />
                </div>
                <!-- 1. Kode Klasifikasi -->
                <div class="col-sm-12 col-12 col-md-6 col-lg-3">
                    <div class="mb-3">
                        <label for="classification_code"
                            class="form-label">{{ __('model.letter.classification_code') }}</label>
                        <select class="form-select" id="classification_code" name="classification_code">
                            <option value="" disabled {{ old('classification_code') ? '' : 'selected' }}>-- Cari Kode
                                Klasifikasi --</option>
                            @foreach ($classifications as $classification)
                                <option value="{{ $classification->code }}" @selected(old('classification_code') == $classification->code)>
                                    {{ $classification->code }} - {{ $classification->type }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- 2. Note -->
                <div class="col-sm-12 col-12 col-md-6 col-lg-3">
                    <x-input-form name="note" :label="__('model.letter.note')" />
                </div>

                <!-- 3. Upload File Lampiran (Server) -->
                <div class="col-sm-12 col-12 col-md-6 col-lg-3">
                    <div class="mb-3">
                        <label for="attachments" class="form-label">{{ __('model.letter.attachment') }}</label>
                        <input type="file" class="form-control @error('attachments') is-invalid @enderror"
                            id="attachments" name="attachments[]" multiple />
                        <span class="error invalid-feedback">{{ $errors->first('attachments') }}</span>
                    </div>
                </div>

                <!-- 4. Link GDrive (Alternatif Memory Server) -->
                <div class="col-sm-12 col-12 col-md-6 col-lg-3">
                    <div class="mb-3">
                        <label for="gdrive_link" class="form-label">{{ __('model.letter.gdrive_link') }}</label>
                        <input type="url" class="form-control @error('gdrive_link') is-invalid @enderror"
                            id="gdrive_link" name="gdrive_link" value="{{ old('gdrive_link') }}"
                            placeholder="https://drive.google.com/..." />
                        <span class="error invalid-feedback">{{ $errors->first('gdrive_link') }}</span>
                        <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">*Gunakan link agar tidak
                            membebani server</small>
                    </div>
                </div>
            </div>
            <div class="card-footer pt-0">
                <button class="btn btn-primary" type="submit">{{ __('menu.general.save') }}</button>
            </div>
        </form>
    </div>

    @push('script')
        <script>
            $(document).ready(function() {
                $('#classification_code').select2({
                    theme: 'bootstrap-5',
                    placeholder: '-- Cari Kode Klasifikasi --',
                    allowClear: true,
                    width: '100%',
                    language: {
                        noResults: function() {
                            return "Klasifikasi tidak ditemukan";
                        },
                        searching: function() {
                            return "Mencari...";
                        }
                    }
                });
            });
        </script>
    @endpush
@endsection
