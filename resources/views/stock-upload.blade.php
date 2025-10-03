<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Stock Price Upload</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .upload-area {
            border: 2px dashed #007bff;
            border-radius: 10px;
            padding: 40px;
            text-align: center;
            transition: all 0.3s ease;
        }
        .upload-area:hover {
            border-color: #0056b3;
            background-color: #f8f9fa;
        }
        .upload-area.dragover {
            border-color: #28a745;
            background-color: #d4edda;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="mb-0">Stock Price Data Upload</h3>
                    </div>
                    <div class="card-body">
                        <form id="uploadForm" enctype="multipart/form-data">
                            @csrf
                            <div class="upload-area" id="uploadArea">
                                <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                <h5>Drag & Drop your Excel file here</h5>
                                <p class="text-muted">or click to browse</p>
                                <input type="file" id="fileInput" name="file" accept=".xlsx,.csv" class="d-none" required>
                                <div class="mt-3">
                                    <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('fileInput').click()">
                                        Choose File
                                    </button>
                                </div>
                            </div>

                            <div class="mt-3">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i>
                                    <strong>Note:</strong> All files are processed in the background for optimal performance.
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary" id="submitBtn">
                                    <span id="submitText">Upload & Process</span>
                                    <span id="loadingSpinner" class="spinner-border spinner-border-sm d-none" role="status"></span>
                                </button>
                                <button type="button" class="btn btn-secondary ms-2" onclick="checkStatus()">
                                    Check Import Status
                                </button>
                            </div>
                        </form>

                        <div id="result" class="mt-4"></div>
                        <div id="status" class="mt-3"></div>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">API Endpoints</h5>
                    </div>
                    <div class="card-body">
                        <h6>Stock Price Analysis APIs:</h6>
                        <ul class="list-unstyled">
                            <li><strong>Compare Two Dates:</strong> <code>GET /api/compare-dates?company=Dummy Company&from_date=2024-01-01&to_date=2024-12-31</code></li>
                            <li><strong>Period Changes:</strong> <code>GET /api/period-change?company=Dummy Company&period=1Y</code></li>
                            <li><strong>Import Status:</strong> <code>GET /api/import-status</code></li>
                        </ul>

                        <h6>Upload APIs:</h6>
                        <ul class="list-unstyled">
                            <li><strong>Upload Stock Data:</strong> <code>POST /api/upload-stock</code> (background processing)</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            const $uploadArea = $('#uploadArea');
            const $fileInput = $('#fileInput');
            const $uploadForm = $('#uploadForm');
            const $submitBtn = $('#submitBtn');
            const $submitText = $('#submitText');
            const $loadingSpinner = $('#loadingSpinner');
            const $result = $('#result');
            const $status = $('#status');

            // Drag and drop functionality
            $uploadArea.on('dragover', function(e) {
                e.preventDefault();
                $(this).addClass('dragover');
            });

            $uploadArea.on('dragleave', function() {
                $(this).removeClass('dragover');
            });

            $uploadArea.on('drop', function(e) {
                e.preventDefault();
                $(this).removeClass('dragover');
                const files = e.originalEvent.dataTransfer.files;
                if (files.length > 0) {
                    $fileInput[0].files = files;
                    updateFileDisplay(files[0]);
                }
            });

            $uploadArea.on('click', function() {
                $fileInput.click();
            });

            $fileInput.on('change', function(e) {
                console.log('File input changed, files:', e.target.files);
                if (e.target.files.length > 0) {
                    updateFileDisplay(e.target.files[0]);
                }
            });

            function updateFileDisplay(file) {
                $uploadArea.html(`
                    <i class="fas fa-file-excel fa-3x text-success mb-3"></i>
                    <h5>${file.name}</h5>
                    <p class="text-muted">Size: ${(file.size / 1024 / 1024).toFixed(2)} MB</p>
                    <button type="button" class="btn btn-outline-secondary" onclick="resetUpload()">Change File</button>
                `);
                
                // Ensure the file input is still in the form
                if (!$fileInput.parent().is('form')) {
                    $uploadForm.append($fileInput);
                }
            }

            window.resetUpload = function() {
                $fileInput.val('');
                $uploadArea.html(`
                    <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                    <h5>Drag & Drop your Excel file here</h5>
                    <p class="text-muted">or click to browse</p>
                    <div class="mt-3">
                        <button type="button" class="btn btn-outline-primary" onclick="$('#fileInput').click()">
                            Choose File
                        </button>
                    </div>
                `);
                
                // Ensure the file input is still in the form
                if (!$fileInput.parent().is('form')) {
                    $uploadForm.append($fileInput);
                }
            };

            $uploadForm.on('submit', function(e) {
                e.preventDefault();
                
                // Debug: Log file input status
                console.log('File input files:', $fileInput[0].files);
                console.log('File input length:', $fileInput[0].files ? $fileInput[0].files.length : 'no files');
                
                // Check if file is selected
                if (!$fileInput[0].files || $fileInput[0].files.length === 0) {
                    $result.html(`
                        <div class="alert alert-danger">
                            <h6>Error!</h6>
                            <p>Please select a file to upload.</p>
                        </div>
                    `);
                    return;
                }
                
                const formData = new FormData(this);
                const endpoint = '/api/upload-stock';
                
                $submitBtn.prop('disabled', true);
                $submitText.text('Uploading...');
                $loadingSpinner.removeClass('d-none');
                
                $.ajax({
                    url: endpoint,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
                        $result.html(`
                            <div class="alert alert-success">
                                <h6>Success!</h6>
                                <p>${data.message}</p>
                                ${data.total_records ? `<p>Total records: ${data.total_records}</p>` : ''}
                            </div>
                        `);
                        
                        // Always check status after background upload
                        checkStatus();
                    },
                    error: function(xhr) {
                        const data = xhr.responseJSON || {};
                        $result.html(`
                            <div class="alert alert-danger">
                                <h6>Error!</h6>
                                <p>${data.error || data.message || 'An error occurred'}</p>
                            </div>
                        `);
                    },
                    complete: function() {
                        $submitBtn.prop('disabled', false);
                        $submitText.text('Upload & Process');
                        $loadingSpinner.addClass('d-none');
                    }
                });
            });

            window.checkStatus = function() {
                $.ajax({
                    url: '/api/import-status',
                    type: 'GET',
                    success: function(data) {
                        $status.html(`
                            <div class="alert alert-info">
                                <h6>Import Status</h6>
                                <p>Total records: ${data.total_records}</p>
                                <p>Status: ${data.status}</p>
                                ${data.latest_import ? `<p>Last import: ${new Date(data.latest_import).toLocaleString()}</p>` : ''}
                            </div>
                        `);
                    },
                    error: function() {
                        $status.html(`
                            <div class="alert alert-danger">
                                <p>Error checking status</p>
                            </div>
                        `);
                    }
                });
            };

        });
    </script>
</body>
</html>
