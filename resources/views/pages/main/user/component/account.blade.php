<div class="col-lg-3">
    <div class="card border-bottom-primary border-left-primary shadow mb-4 p-3">
        <div class="s-body text-center mt-3">
            <img src="{{ $profileImage }}" alt="avatar" class="rounded-circle img-fluid shadow"
                style="width: 150px; height: 150px;">
            <h5 class="mt-3 pb-0">{{ $user->mu_name ?? '' }}</h5>
            <br>
            <div class="d-flex justify-content-center mb-2">
                <button data-bs-toggle="modal" data-bs-target="#exampleModal" type="button" class="btn btn-primary">
                    Change Profile Picture
                </button>
            </div>
        </div>
    </div>
    <div class="card account-nav border-bottom-primary border-left-primary shadow mb-4 mb-lg-0">
        <div class="card-body p-0">
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between p-3">
                    <a href="{{ route('profile') }}"><i class="bi bi-person-fill m-2"></i>Profile</a>
                </li>
                <li class="list-group-item d-flex justify-content-between p-3">
                    <a href="{{route('accountDetail')}}"><i class="bi bi-person-lines-fill m-2"></i>Account Detail</a>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <a href="{{route('jobApply')}}"><i class="bi bi-clipboard2-check m-2"></i>Jobs Applied</a>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <a href="{{route('jobSaved')}}"><i class="bi bi-bookmarks m-2"></i>Saved Jobs</a>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <form id="logout-form" action="{{ route('logout') }}" method="POST"
                        class="d-flex align-items-center">
                        @csrf
                        <button type="submit" class="btn p-0 m-0 d-flex align-items-center">
                            <i class="bi bi-box-arrow-in-left m-2"></i> Log Out
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>

<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title pb-0" id="exampleModalLabel">Change Profile Picture</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="uploadForm" action="{{ url('/uploadImageProfile') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="image" class="form-label">Profile Image</label>
                        <input type="file" class="form-control" id="image" accept="image/*" required>
                    </div>
                    <div class="text-center">
                        <img id="preview"
                            src="{{ asset('images/profile/' . ($userImage->ti_url ?? 'default-profile.png')) }}"
                            alt="Preview" class="img-fluid mt-3" style="max-width: 100%; display: none;">
                        <canvas id="canvas" style="display: none; max-width: 100%;"></canvas>
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        <button type="button" class="btn btn-primary mx-3" onclick="cropImage()">Crop & Upload</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                    <input type="hidden" id="croppedImage" name="croppedImage">
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    let cropper;
    let canvas = document.getElementById("canvas");
    let preview = document.getElementById("preview");

    document.getElementById('image').addEventListener('change', function (event) {
        const file = event.target.files[0];

        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                canvas.style.display = 'none';

                if (cropper) {
                    cropper.destroy();
                }

                cropper = new Cropper(preview, {
                    aspectRatio: 1,
                    viewMode: 2,
                    autoCropArea: 1,
                });
            };
            reader.readAsDataURL(file);
        }
    });

    function cropImage() {
        if (cropper) {
            let croppedCanvas = cropper.getCroppedCanvas();
            let croppedImageDataURL = croppedCanvas.toDataURL("image/png");
            document.getElementById('croppedImage').value = croppedImageDataURL;
            document.getElementById('uploadForm').submit();
        }
    }
</script>