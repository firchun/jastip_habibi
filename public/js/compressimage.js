

        /**
         * Compress image
         * ----------------------------------------
         */
        
         function resizeFoto(e, urutan) {

            console.log(e, urutan);

            document.getElementById('input_foto'+urutan).value = '';

            var file = e.target.files[0];

            if(file.type == "image/jpeg" || file.type == "image/png") {

                var reader = new FileReader();
                reader.onload = function(readerEvent) {

                    var image = new Image();
                    image.onload = function(imageEvent) {
                        var max_size = 600;

                        if(urutan > 2) {
                            max_size = 300;
                        }

                        var w = image.width;
                        var h = image.height;

                        if(w > h) {
                            if(w > max_size) {
                                h *= max_size/w;
                                w = max_size;
                            }
                        } else {
                            if(h > max_size) {
                                w *= max_size/h;
                                h = max_size;
                            }
                        }

                        var canvas = document.createElement('canvas');
                        canvas.width = w;
                        canvas.height = h;
                        canvas.getContext('2d').drawImage(image, 0, 0, w, h);

                        if(file.type == "image/jpeg") {
                            var dataURL = canvas.toDataURL("image/jpeg", 1.0);
                        } else {
                            var dataURL = canvas.toDataURL("image/png");
                        }

                        document.getElementById('input_foto'+urutan).value = dataURL;
                    }
                    image.src = readerEvent.target.result;
                }
                reader.readAsDataURL(file);
            } else {
                document.getElementById('file_foto'+urutan).value = '';
                alert('Hanya gunakan gambar dengan format JPG atau PNG');
            }
        }

        function fileChange(e) {
            resizeFoto(e, 1)
        }

        document.getElementById('file_foto1').addEventListener('change', fileChange, false);

        function fileChange2(e) {
            resizeFoto(e, 2)
        }

        document.getElementById('file_foto2').addEventListener('change', fileChange2, false);
        
