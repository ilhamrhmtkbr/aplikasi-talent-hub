</main>
<footer>
    <p>footer</p>
</footer>
<?php if ($isNeedInputImage) : ?>
    <script>
        const imageInputs = document.querySelectorAll('#imageInput');
        const imagePreviews = document.querySelectorAll('#imagePreview');
        const imageWrapper = document.querySelectorAll('.gen-form-image-wrapper.new');

        imageInputs.forEach((input, index) => {
            input.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();

                    reader.onload = function() {
                        imageWrapper[index].style.display = 'grid';
                        imagePreviews[index].src = reader.result;
                    };

                    reader.readAsDataURL(file);
                } else {
                    imagePreviews[index].style.display = 'none';
                }
            });
        });
    </script>
<?php endif ?>
</body>

</html>