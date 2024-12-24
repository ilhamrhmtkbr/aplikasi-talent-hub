</main>
<footer>
    <p>footer</p>
</footer>
<script>
    const currentTheme = localStorage.getItem('theme');
    const toggleBtn = document.getElementById('toggle-theme');

    if (currentTheme) {
        document.body.className = currentTheme;
        toggleBtn.setAttribute('style', 'fill:white');
    } else {
        toggleBtn.setAttribute('style', 'fill:black');
    }

    toggleBtn.addEventListener('click', () => {
        const currentMode = document.body.classList.contains('dark-mode') ? 'dark-mode' : '';

        const newMode = currentMode === 'dark-mode' ? '' : 'dark-mode';

        document.body.className = newMode;

        localStorage.setItem('theme', newMode);

        if (newMode === 'dark-mode') {
            toggleBtn.setAttribute('style', 'fill:white');
        } else {
            toggleBtn.setAttribute('style', 'fill:black');
        }
    });
</script>
<?php if ($isNeedJsScriptForInputImage) : ?>
    <script>
        const imageInputs = document.querySelectorAll('#imageInput');
        const imageOld = document.querySelectorAll('#imageOld');
        const imagePreviews = document.querySelectorAll('#imagePreview');
        const imageWrapper = document.querySelectorAll('.gen-form-image-wrapper.new');

        imageInputs.forEach((input, index) => {
            input.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();

                    reader.onload = function() {
                        imageWrapper[index].style.display = 'grid';
                        if (!imageOld[index].src) {
                            imageOld[index].style.display = 'none';
                        }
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
<?php if ($isNeedCssJsFileForFilterData) : ?>
    <script>
        const filterDataByList = document.querySelectorAll('.filter-data-by-list');
        const filterDataByListModal = document.querySelectorAll('.filter-data-by-list-modal');
        const filterDataByListClose = document.querySelectorAll('.filter-data-by-list-close');

        filterDataByList.forEach((filter, index) => {
            filter.addEventListener('click', function() {
                filterDataByListModal[index].classList.add('active')
            });
        });

        filterDataByListClose.forEach((close, index) => {
            close.addEventListener('click', function() {
                filterDataByListModal[index].classList.remove('active')
            })
        })
    </script>
<?php endif ?>
<?php if (preg_match("[/employee/attendance]", $path)): ?>
    <script src="/assets/js/Employee/html5-qrcode.min.js"></script>
<?php endif ?>
</body>

</html>