@extends('app.layout')
@section('content')
    <div class="page">
        @include('app.components.topbar')
        <!-- Start Page title and tab -->
        <div class="section-body">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center ">
                    <div class="header-action">
                        <h1 class="page-title">Chat</h1>
                        <ol class="breadcrumb page-breadcrumb">
                            <li class="breadcrumb-item"><a href="#">University</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Chat</li>
                        </ol>
                    </div>
                    {{-- <ul class="list-unstyled team-info mb-0">
                        <li class="mr-4">Rerecent Chat</li>
                        <li><img src="{{ asset('assets') }}/images/xs/avatar1.jpg" data-toggle="tooltip" title=""
                                alt="Avatar" data-original-title="Avatar"></li>
                        <li><img src="{{ asset('assets') }}/images/xs/avatar2.jpg" data-toggle="tooltip" title=""
                                alt="Avatar" data-original-title="Avatar"></li>
                        <li><img src="{{ asset('assets') }}/images/xs/avatar5.jpg" data-toggle="tooltip" title=""
                                alt="Avatar" data-original-title="Avatar"></li>
                    </ul> --}}
                </div>
            </div>
        </div>
        <div class="section-body mt-4 chat_app">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <div class="card">
                            <div class="card-header bline">
                                <h3 class="card-title {{ $user_dest->roles == 'admin' ? 'text-danger' : '' }}">
                                    <a href="{{ auth()->user()->admin_id 
                                    	? $user_dest->user->mahasiswa_id 
                                        	? route('app.admin.mahasiswa.show', $user_dest->user->mahasiswa_id) 
                                            : route('app.admin.admin.show', $user_dest->user->admin_id) 
                                        : route('app.account', $user_dest->user->id) 
                                     }}">
                                        {{ $user_dest->nama_lengkap }}
                                    </a>
                                    <small>{{ $user_dest->nim ?? 'Fakultas ' . $user_dest->fakultas }}</small>
                                </h3>
                                <div class="card-options">
                                    {{-- <a href="javascript:void(0)" class="p-1 chat_list_btn"><i
                                            class="fa fa-align-right"></i></a>
                                    <a href="javascript:void(0)" class="p-1"><i class="fa fa-plus"></i></a>
                                    <a href="javascript:void(0)" class="p-1"><i class="fa fa-cog"></i></a> --}}
                                    {{-- <a href="javascript:void(0)" class="p-1"><i class="fa fa-refresh"></i></a> --}}
                                </div>
                            </div>
                            <div class="card-body chat_windows">
                                <ul class="mb-0" id="chat_windows">
                                    {{-- <li class="other-message">
                                        <img class="avatar mr-3" src="{{ asset('assets') }}/images/xs/avatar2.jpg"
                                            alt="avatar">
                                        <div class="message">
                                            <p class="bg-light-blue">Are we meeting today?</p>
                                            <span class="time">10:10 AM, Today</span>
                                        </div>
                                    </li>
                                    <li class="other-message">
                                        <img class="avatar mr-3" src="{{ asset('assets') }}/images/xs/avatar3.jpg"
                                            alt="avatar">
                                        <div class="message">
                                            <p class="bg-light-cyan">Hi Aiden, how are you? How is the project
                                                coming along?</p>
                                            <p class="bg-light-cyan">Are we meeting today?</p>
                                            <span class="time">10:15 AM, Today</span>
                                        </div>
                                    </li>
                                    <li class="my-message">
                                        <div class="message">
                                            <p class="bg-light-gray">Project has been already finished and I have
                                                results to show you.</p>
                                            <div class="file_folder">
                                                <a href="javascript:void(0);">
                                                    <div class="icon">
                                                        <i class="fa fa-file-excel-o text-success"></i>
                                                    </div>
                                                    <div class="file-name">
                                                        <p class="mb-0 text-muted">Report2017.xls</p>
                                                        <small>Size: 68KB</small>
                                                    </div>
                                                </a>
                                                <a href="javascript:void(0);">
                                                    <div class="icon">
                                                        <i class="fa fa-file-word-o text-primary"></i>
                                                    </div>
                                                    <div class="file-name">
                                                        <p class="mb-0 text-muted">Report2017.doc</p>
                                                        <small>Size: 68KB</small>
                                                    </div>
                                                </a>
                                            </div>
                                            <span class="time">10:17 AM, Today</span>
                                        </div>
                                    </li>
                                    <li class="other-message">
                                        <img class="avatar mr-3" src="{{ asset('assets') }}/images/xs/avatar4.jpg"
                                            alt="avatar">
                                        <div class="message">
                                            <div class="media_img">
                                                <img src="{{ asset('assets') }}/images/gallery/1.jpg"
                                                    class="w150 img-thumbnail" alt="" />
                                                <img src="{{ asset('assets') }}/images/gallery/2.jpg"
                                                    class="w150 img-thumbnail" alt="" />
                                            </div>
                                            <span class="time">10:15 AM, Today</span>
                                        </div>
                                    </li>
                                    <li class="other-message">
                                        <span class="avatar avatar-blue mr-3">NG</span>
                                        <div class="message">
                                            <p class="bg-light-pink">Are we meeting today I have results?</p>
                                            <p class="bg-light-pink">Project has been already finished and to show
                                                you.</p>
                                            <span class="time">10:18 AM, Today</span>
                                        </div>
                                    </li>
                                    <li class="my-message">
                                        <div class="message">
                                            <p class="bg-light-gray">Well we have good budget for the project</p>
                                            <span class="time">10:25 AM, Today</span>
                                        </div>
                                    </li>
                                    <li class="my-message">
                                        <div class="message">
                                            <div class="media_img">
                                                <img src="{{ asset('assets') }}/images/gallery/3.jpg"
                                                    class="w100 img-thumbnail" alt="" />
                                                <img src="{{ asset('assets') }}/images/gallery/4.jpg"
                                                    class="w100 img-thumbnail" alt="" />
                                                <img src="{{ asset('assets') }}/images/gallery/5.jpg"
                                                    class="w100 img-thumbnail" alt="" />
                                                <img src="{{ asset('assets') }}/images/gallery/6.jpg"
                                                    class="w100 img-thumbnail" alt="" />
                                            </div>
                                            <span class="time">10:25 AM, Today</span>
                                        </div>
                                    </li> --}}
                                </ul>
                                <div class="chat-message clearfix">
                                    <input type="file" id="input_image" name="image" onchange="uploadFile('image')"
                                        accept="image/*" style="display: none;" />
                                    <input type="file" id="input_file" name="file" onchange="uploadFile('file')"
                                        style="display: none;" />
                                    <a href="javascript:void(0);" onclick="triggerUpload('image')"><i
                                            class="icon-camera"></i></a>
                                    <a href="javascript:void(0);" onclick="triggerUpload('file')"><i
                                            class="icon-paper-clip"></i></a>
                                    <div class="input-group mb-0">
                                        <input type="text" class="form-control" placeholder="Enter text here..."
                                            id="chatInput">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        const _token = "{{ csrf_token() }}"
        const chat_windows = $('#chat_windows')

        $('#chatInput').on('keyup', (e) => {
            if (e.code == "Enter") {
                sendMessage({
                    value: e.target.value,
                    type: "text"
                })
                e.target.value = ""
            }
        })

        function triggerUpload(type) {
            $('#input_' + type).click();
        }

        function uploadFile(type) {
            sendMessage({
                value: $("#input_" + type)[0].files[0],
                type: type
            })
        }

        function sendMessage({
            value,
            type
        }) {
            let formData = new FormData();
            formData.append('value', value)
            formData.append('type', type)

            $.ajax({
                url: "{{ route('app.chat.private.send', $user_id) }}",
                data: formData,
                headers: {
                    'X-CSRF-Token': _token
                },
                processData: false,
                contentType: false,
                type: 'POST',
                success: function(data) {
                    renderChat(data.messages);
                }
            })
        }

        setInterval(() => {
            $.ajax({
                url: "{{ route('app.chat.private.fetch', $user_id) }}",
                success: function(data) {
                    for (let i = 0; i < data.messages.length; i++) {
                        renderChat(data.messages[i]);
                    }
                }
            })
        }, 1000)

        id_message_already_rendered = [];

        function renderChat({
            id,
            sender,
            diffHumanTime,
            type,
            value,
            size
        }) {
            if (id_message_already_rendered.includes(id)) return;
            id_message_already_rendered.push(id);

            switch (type) {
                case 'text':
                    chat_windows.append(sender.isMe ?
                        my_chat_text(id, value, diffHumanTime) :
                        other_chat_text(id, value, diffHumanTime, sender)
                    )
                    break;
                case 'image':
                    chat_windows.append(sender.isMe ?
                        my_chat_image(id, value, diffHumanTime) :
                        other_chat_image(id, value, diffHumanTime, sender)
                    )
                    break;
                case 'file':
                    chat_windows.append(sender.isMe ?
                        my_chat_file(id, value, size, diffHumanTime) :
                        other_chat_file(id, value, size, diffHumanTime, sender)
                    )
                    break;
            }

            chat_windows.scrollTop(chat_windows[0].scrollHeight);
        }

        const my_chat_text = (id, value, diffHumanTime) => `
        <li key="${id}" class="my-message">
            <div class="message">
                <p class="bg-light-gray">${value}</p>
                <span class="time">${diffHumanTime}</span>
            </div>
        </li>`

        const other_chat_text = (id, value, diffHumanTime, sender) => `
        <li key="${id}" class="other-message">
            <img class="avatar mr-3" src="${sender.photo}"
                alt="avatar">
            <div class="message">
                <p class="bg-light-blue">${value}</p>
                <span class="time">${diffHumanTime}</span>
            </div>
        </li>`

        const my_chat_image = (id, value, diffHumanTime) => `
        <li key="${id}" class="my-message">
            <div class="message">
                <div class="media_img">
                    <img src="{{ asset('upload') }}/${value}"
                        class="w100 img-thumbnail" alt="" />
                </div>
                <span class="time">${diffHumanTime}</span>
            </div>
        </li>`

        const other_chat_image = (id, value, diffHumanTime, sender) => `
        <li class="other-message">
            <img class="avatar mr-3" src="${sender.photo}"
                alt="avatar">
            <div class="message">
                <div class="media_img">
                    <img src="{{ asset('upload') }}/${value}"
                        class="w150 img-thumbnail" alt="" />
                </div>
                <span class="time">${diffHumanTime}</span>
            </div>
        </li>`

        const my_chat_file = (id, value, size, diffHumanTime) => `
        <li class="my-message">
            <div class="message">
                <div class="file_folder">
                    <a href="{{ asset('upload') }}/${value}">
                        <div class="icon">
                            <i class="fa fa-file text-success"></i>
                        </div>
                        <div class="file-name">
                            <p class="mb-0 text-muted">${value.split('-').pop()}</p>
                            <small>Size: ${humanFileSize(size)}</small>
                        </div>
                    </a>
                </div>
                <span class="time">${diffHumanTime}</span>
            </div>
        </li>`

        const other_chat_file = (id, value, size, diffHumanTime, sender) => `
        <li class="other-message">
            <img class="avatar mr-3" src="${sender.photo}"
                alt="avatar">
            <div class="message">
                <div class="file_folder">
                    <a href="{{ asset('upload') }}/${value}">
                        <div class="icon">
                            <i class="fa fa-file text-success"></i>
                        </div>
                        <div class="file-name">
                            <p class="mb-0 text-muted">${value.split('-').pop()}</p>
                            <small>Size: ${humanFileSize(size)}</small>
                        </div>
                    </a>
                </div>
                <span class="time">${diffHumanTime}</span>
            </div>
        </li>`

        function humanFileSize(bytes, si = false, dp = 1) {
            const thresh = si ? 1000 : 1024;

            if (Math.abs(bytes) < thresh) return bytes + ' B';

            const units = si ? ['kB', 'MB', 'GB', 'TB', 'PB', 'EB', 'ZB', 'YB'] : ['KiB', 'MiB', 'GiB', 'TiB', 'PiB', 'EiB',
                'ZiB', 'YiB'
            ];

            let u = -1;
            const r = 10 ** dp;

            do {
                bytes /= thresh;
                ++u;
            } while (Math.round(Math.abs(bytes) * r) / r >= thresh && u < units.length - 1);

            return bytes.toFixed(dp) + ' ' + units[u];
        }
    </script>
@endsection
