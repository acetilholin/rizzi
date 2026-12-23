@extends('auth-master.master')
@section('content')
    <x-navbar title="Galleria" users="users" stats="stats" offers="offerte" gallery=""></x-navbar>
    <div class="container">
        <div class="row">
            <div class="message-content mt-4 col-12">
                @include('messages.display')
                @yield('content')
            </div>
            <div class="col-12">
            <div class="admin-card mt-3 mb-5">
            <table class="table text-center table-hover admin-table gallery-table mb-0">
                <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">{{ trans('image.category') }}</th>
                    <th scope="col">{{ trans('image.image') }}</th>
                    <th scope="col">
                        {!! Html::image('countries/it.svg','drzava', array('width' => '30px', 'height' => '30px', 'class' => 'flag')) !!}
                    </th>
                    <th>
                        {!! Html::image('countries/gb.svg','drzava', array('width' => '30px', 'height' => '30px', 'class' => 'flag')) !!}
                    </th>
                    <th scope="col">{{ trans('image.edit') }}</th>
                </tr>
                </thead>
                <tbody>
                @php ( $index = 1 )
                @foreach($images as $image)
                    <tr>
                        <th scope="row">{{ $index }}</th>
                        <td class="cell-category"><span class="badge-category">{{ trans('image.'.$image->category) }}</span></td>
                        <td class="cell-image"><img src="{{ asset($image->path) }}" class="open-image thumb" id="{{ $image->id }}" alt=""></td>
                        <td class="caption" data-label="IT">{{ $image->caption_it }}</td>
                        <td class="caption" data-label="EN">{{ $image->caption_en }}</td>
                        <td class="pointer cell-actions">
                            <div class="edit-image btn-edit" id="{{ $image->id }}">
                                <i class="fas fa-pencil-alt"></i>
                            </div>
                        </td>
                    </tr>
                    @php  ( $index ++ )
                @endforeach
                </tbody>
            </table>
            </div>
            </div>
        </div>
    </div>

    <!--  image modal  -->
    <x-image-modal></x-image-modal>

    <!-- update image  -->
    <x-update-image></x-update-image>

@endsection

