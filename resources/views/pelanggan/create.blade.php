<!-- Button trigger modal -->
<button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalUpload">
  + Unggah Dokumen
</button>

<!-- Modal -->
<div class="modal fade" id="modalUpload" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:16px;">
      <div class="modal-body p-4">
        <h4 class="text-center fw-bold mb-4">Unggah</h4>

        @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ route('dokumen.store') }}" method="POST" enctype="multipart/form-data">
          @csrf

          <label class="form-label small">UNGGAH DOKUMEN</label>
          <input type="file" name="dokumen" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>

          <small class="text-danger d-block mt-2">
            *Unggah file dengan format PDF Maks 10MB.
          </small>

          <div class="d-flex justify-content-end gap-2 mt-4">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-danger">Tambah</button>
          </div>
        </form>

      </div>
    </div>
  </div>
</div>