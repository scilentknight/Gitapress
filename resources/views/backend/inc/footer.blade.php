<footer id="footer" class="footer">
    <div class="copyright">
    Copyright &copy; {{ now()->year }} <strong><a href="https://gitapressnepal.com" target="_blank">{{ $landing_data['company_name'] }}</a></strong>
    </div>
</footer><!-- End Footer -->

<a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
    <script>
        $('.redirect-url').on('change', function () {
            let url = $(this).data('url');
            if (url) {
                window.location.href = url;
            }
        });
    </script>
    <script src="{{ dynamicAsset('public/backend/vendor/apexcharts/apexcharts.min.js')}}"></script>
    <script src="{{ dynamicAsset('public/backend/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{ dynamicAsset('public/backend/vendor/chart.js/chart.umd.js')}}"></script>
    <script src="{{ dynamicAsset('public/backend/vendor/echarts/echarts.min.js')}}"></script>
    <script src="{{ dynamicAsset('public/backend/vendor/quill/quill.min.js')}}"></script>
    <script src="{{ dynamicAsset('public/backend/vendor/tinymce/tinymce.min.js')}}"></script>
    <script src="{{ dynamicAsset('public/backend/vendor/php-email-form/validate.js')}}"></script>
    <script src="{{ dynamicAsset('public/backend/js/main.js')}}"></script>
    <script src="{{ dynamicAsset('public/backend/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{ dynamicAsset('public/backend/js/dataTables.bootstrap4.min.js')}}"></script>
    <script src="{{ dynamicAsset('public/backend/js/datatables-demo.js')}}"></script>
    <script src="{{ dynamicAsset('public/backend/js/datatables.js')}}"></script>

    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.summernote').summernote({
                height: 300,
                placeholder: 'Write description here...',
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'strikethrough', 'superscript', 'subscript', 'clear']],
                    ['fontname', ['fontname']],
                    ['fontsize', ['fontsize']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['height', ['height']],
                    ['alignment', ['align', 'alignLeft', 'alignCenter', 'alignRight', 'alignJustify']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video', 'hr']],
                    ['misc', ['undo', 'redo']],
                    ['view', ['fullscreen', 'codeview']],
                    ['help', ['help']]
                ],
                fontSizes: ['8', '9', '10', '11', '12', '14', '16', '18', '24', '36'],
            });
        });
    </script>

