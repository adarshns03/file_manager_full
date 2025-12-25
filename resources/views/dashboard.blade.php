<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">My Profile Page</h2>
    </x-slot>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropify/0.2.2/css/dropify.min.css">

    <div class="page-wrapper">
        <div class="content-box">
            <form method="POST" action="{{ route('files.store') }}" enctype="multipart/form-data" id="docForm">
                @csrf
                <input type="hidden" name="id" id="document_id">
                <input type="hidden" name="_method" id="method_field" value="POST">

                <div class="form-box">
                    <div class="form-group">
                        <label>Enter Title</label>
                        <input type="text" name="title" required>
                    </div>

                    <div class="form-group">
                        <label>Enter Description</label>
                        <textarea name="description" rows="3"></textarea>
                    </div>

                    <div class="upload-row">
                        <input type="file" name="file" class="dropify">
                        <div class="form-group" style="display:flex; align-items:center; gap:10px;">
                        <label style="margin:0;">Save to Cloud</label>
                        <label class="switch">
                            <input type="checkbox" name="save_to_cloud" value="1">
                            <span class="slider"></span>
                        </label>
                    </div>

                    </div>

                    <br><br>

                    <div style="display:flex; gap:10px;">
                        <input type="submit" value="Submit" class="submit-btn" id="submitBtn">
                        <button type="button" class="cancel-btn" id="cancelBtn" style="display:none; background:#6b7280; color:white; padding:10px 28px; border:none; border-radius:6px; cursor:pointer;">Cancel</button>
                    </div>
                </div>
            </form>

            <div style="margin-top:40px;">
                <table style="width:100%;border-collapse:collapse;">
                    <thead>
                        <tr style="background:#f2f2f2;">
                            <th style="padding:10px;border:1px solid #ddd;">Title</th>
                            <th style="padding:10px;border:1px solid #ddd;">Description</th>
                            <th style="padding:10px;border:1px solid #ddd;">File</th>
                            <th style="padding:10px;border:1px solid #ddd;">Created</th>
                            <th style="padding:10px;border:1px solid #ddd;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        @forelse($documents as $document)
                            <tr id="row_{{ $document->id }}">
                                <td class="row-title" style="padding:10px;border:1px solid #ddd;">{{ $document->title }}</td>
                                <td class="row-description" style="padding:10px;border:1px solid #ddd;">{{ $document->description ?? '-' }}</td>
                                <td class="row-file" style="padding:10px;border:1px solid #ddd;">{{ $document->file_path ? 'Available' : 'None' }}</td>
                                <td class="row-date" style="padding:10px;border:1px solid #ddd;">{{ $document->created_at->format('d/m/Y H:i:s') }}</td>
                                <td style="padding:10px;border:1px solid #ddd; text-align:center;">
                                    <button class="edit-btn" data-id="{{ $document->id }}" data-title="{{ $document->title }}" data-description="{{ $document->description }}" style="background:#f59e0b; color:white; border:none; padding:5px 10px; border-radius:4px; cursor:pointer; margin-right:5px;">Edit</button>
                                    <button class="download-btn" data-id="{{ $document->id }}"style="background:#f59e0b; color:white; border:none; padding:5px 10px; border-radius:4px; cursor:pointer; margin-right:5px;">Download</button>    
                                    <button class="delete-btn" data-id="{{ $document->id }}" style="background:#ef4444; color:white; border:none; padding:5px 10px; border-radius:4px; cursor:pointer;">Delete</button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="padding:20px;text-align:center;">No documents found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropify/0.2.2/js/dropify.min.js"></script>

    <script>
        const ROUTES = {
            store: "{{ route('files.store') }}",
            update: "{{ route('files.update', 'ID') }}",
            destroy: "{{ route('files.destroy', 'ID') }}"
        };
        $(document).on('click', '.download-btn', function (e) {
            e.preventDefault();
            const id = $(this).data('id');
            window.location.href = `/files/${id}/download`;
        });


        $(document).ready(function () {
            let drEvent;
            try {
                drEvent = $('.dropify').dropify();
            } catch(e) {}

            function getCsrfToken() {
                return $('meta[name="csrf-token"]').attr('content') || $('input[name="_token"]').val();
            }

            function resetForm() {
                $('#docForm')[0].reset();
                $('#document_id').val('');
                $('#submitBtn').val('Submit');
                $('#cancelBtn').hide();
                
                if(drEvent && drEvent.data('dropify')) {
                    drEvent.data('dropify').clearElement();
                }
            }

            $(document).on('click', '.delete-btn', function(e) {
                e.preventDefault();
                if(!confirm('Are you sure you want to delete this document?')) return;

                const id = $(this).data('id');
                const url = ROUTES.destroy.replace('ID', id);
                const token = getCsrfToken();

                $.ajax({
                    url: url,
                    method: 'POST',
                    data: { 
                        _token: token,
                        _method: 'DELETE' 
                    },
                    success: function(res) {
                        if(res.success) {
                            $('#row_' + id).remove();
                            if ($('#tableBody tr').length === 0) {
                                $('#tableBody').html('<tr><td colspan="5" style="padding:20px;text-align:center;">No documents found</td></tr>');
                            }
                        }
                    },
                    error: function(xhr) {
                        alert('Error deleting document');
                    }
                });
            });

            $(document).on('click', '.edit-btn', function(e) {
                e.preventDefault();
                const id = $(this).data('id');
                const title = $(this).data('title');
                const description = $(this).data('description');

                $('#document_id').val(id);
                $('input[name="title"]').val(title);
                $('textarea[name="description"]').val(description);
                $('#submitBtn').val('Update Document');
                $('#cancelBtn').show();

                $('html, body').animate({
                    scrollTop: $(".form-box").offset().top - 100
                }, 500);
            });

            $(document).on('click', '#cancelBtn', function(e) {
                e.preventDefault();
                resetForm();
            });

            $(document).on('submit', '#docForm', function(e) {
                e.preventDefault();
                
                const id = $('#document_id').val();
                const url = id ? ROUTES.update.replace('ID', id) : ROUTES.store;
                const formData = new FormData(this);

                $.ajax({
                    url: url,
                    method: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(res) {
                        if (res.success) {
                            const data = res.data;
                            
                            if (id) {
                                const row = $('#row_' + id);
                                row.find('.row-title').text(data.title);
                                row.find('.row-description').text(data.description || '-');
                                row.find('.row-file').text(data.file_path ? 'Available' : 'None');
                                
                                const editBtn = row.find('.edit-btn');
                                editBtn.data('title', data.title);
                                editBtn.data('description', data.description);
                            } else {
const newRow = `<tr id="row_${data.id}">
    <td class="row-title" style="padding:10px;border:1px solid #ddd;">${data.title}</td>
    <td class="row-description" style="padding:10px;border:1px solid #ddd;">${data.description || '-'}</td>
    <td class="row-file" style="padding:10px;border:1px solid #ddd;">${data.file_path ? 'Available' : 'None'}</td>
    <td class="row-date" style="padding:10px;border:1px solid #ddd;">${data.formatted_date}</td>
    <td style="padding:10px;border:1px solid #ddd; text-align:center;">
        <button class="edit-btn" 
            data-id="${data.id}" 
            data-title="${data.title}" 
            data-description="${data.description}"
            style="background:#f59e0b; color:white; border:none; padding:5px 10px; border-radius:4px; cursor:pointer; margin-right:5px;">
            Edit
        </button>

        <button class="download-btn" 
            data-id="${data.id}"
            style="background:#10b981; color:white; border:none; padding:5px 10px; border-radius:4px; cursor:pointer; margin-right:5px;">
            Download
        </button>

        <button class="delete-btn" 
            data-id="${data.id}"
            style="background:#ef4444; color:white; border:none; padding:5px 10px; border-radius:4px; cursor:pointer;">
            Delete
        </button>
    </td>
</tr>`;


                                if ($('#tableBody tr td[colspan]').length) {
                                    $('#tableBody').empty();
                                }
                                $('#tableBody').prepend(newRow);
                            }
                            resetForm();
                        }
                    },
                    error: function(xhr) {
                        alert('Error saving document');
                    }
                });
            });
        });
        
    </script>

    <style>
        .submit-btn {
            background-color: #2563eb;
            color: #ffffff;
            padding: 10px 28px;
            font-size: 14px;
            font-weight: 500;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .submit-btn:hover {
            background-color: #1e40af;
        }

        .page-title {
            font-size: 20px;
            font-weight: bold;
            color: #1f2937;
        }

        .page-wrapper {
            padding: 40px 0;
        }

        .content-box {
            width: 90%;
            max-width: 1200px;
            margin: auto;
        }

        .form-box {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 20px;
            margin-bottom: 24px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            color: #4b5563;
            margin-bottom: 6px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 8px;
            font-size: 14px;
            border: 1px solid #d1d5db;
            border-radius: 4px;
        }
        .switch {
            position: relative;
            display: inline-block;
            width: 44px;
            height: 24px;
        }
        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        .slider {
            position: absolute;
            cursor: pointer;
            inset: 0;
            background-color: #ccc;
            transition: .3s;
            border-radius: 24px;
        }
        .slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .3s;
            border-radius: 50%;
        }
        input:checked + .slider {
            background-color: #2563eb;
        }
        input:checked + .slider:before {
            transform: translateX(20px);
        }

    </style>
</x-app-layout>