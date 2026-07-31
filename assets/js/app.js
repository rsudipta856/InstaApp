document.addEventListener('DOMContentLoaded', function () {

  var imageInput = document.getElementById('postImageInput');
  var uploadArea = document.getElementById('uploadArea');
  var previewWrap = document.getElementById('previewWrap');
  var previewImg = document.getElementById('previewImg');
  var removeBtn = document.getElementById('removeImage');

  if (imageInput && uploadArea) {
    uploadArea.addEventListener('click', function () {
      imageInput.click();
    });

    imageInput.addEventListener('change', function (e) {
      var file = e.target.files[0];
      if (!file) return;
      var reader = new FileReader();
      reader.onload = function (ev) {
        previewImg.src = ev.target.result;
        uploadArea.style.display = 'none';
        previewWrap.style.display = 'block';
      };
      reader.readAsDataURL(file);
    });

    if (removeBtn) {
      removeBtn.addEventListener('click', function () {
        imageInput.value = '';
        previewWrap.style.display = 'none';
        uploadArea.style.display = 'block';
        previewImg.src = '';
      });
    }
  }

  var editAvatarInput = document.getElementById('editAvatarInput');
  var editAvatarOverlay = document.getElementById('editAvatarOverlay');

  if (editAvatarInput && editAvatarOverlay) {
    editAvatarOverlay.addEventListener('click', function () {
      editAvatarInput.click();
    });

    editAvatarInput.addEventListener('change', function (e) {
      var file = e.target.files[0];
      if (!file) return;
      var reader = new FileReader();
      reader.onload = function (ev) {
        var img = document.getElementById('editAvatarImg');
        if (img) {
          img.src = ev.target.result;
        }
      };
      reader.readAsDataURL(file);
    });
  }

});
