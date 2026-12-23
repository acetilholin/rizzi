@extends('auth-master.master')
@section('content')
    <x-navbar title="Utenti" users="" stats="stats" offers="offers" gallery="galleria"></x-navbar>
    <div class="container">
        <div class="row">
            <div class="message-content mt-4 col-12">
                @include('messages.display')
                @yield('content')
            </div>
            <div class="col-12">
            <div class="admin-card mt-3 mb-5">
            <table class="table text-center table-hover admin-table users-table mb-0">
                <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">{{ trans('users.name') }}</th>
                    <th scope="col">{{ trans('users.email') }}</th>
                    <th scope="col">{{ trans('users.approved') }}</th>
                    <th scope="col">{{ trans('users.lastLogin') }}</th>
                    <th scope="col">
                        {{ trans('users.state') }}
                        <i class="fas fa-info-circle" id="u-state" style="color: lightgray" data-toggle="country" title="Paese da cui l'utente ha effettuato l'ultimo accesso." data-placement="top"></i>
                    </th>
                    <th scope="col">
                        {{ trans('users.online') }}
                        <i class="fas fa-info-circle" id="u-online" style="color: lightgray" data-toggle="online" title="Utenti presenti negli ultimi 5 minuti." data-placement="top"></i>
                    </th>
                    <th scope="col">{{ trans('users.edit') }}</th>
                </tr>
                </thead>
                <tbody>
                @php ( $index = 1 )
                 @foreach($users as $user)
                     <tr>
                         <th scope="row">{{ $index }}</th>
                         <td class="user-name">{{ $user['name'] }}</td>
                         <td class="user-email" data-label="{{ trans('users.email') }}">{{ $user['email'] }}</td>
                         <td data-label="{{ trans('users.approved') }}">
                             {!! $user['approved'] ? '<i class="fas fa-check-circle icon-on"></i>' : '<i class="fas fa-times-circle icon-no"></i>' !!}
                         </td>
                         <td data-label="{{ trans('users.lastLogin') }}">{{ date("d-m-Y H:i", strtotime($user['last_seen'])) }}</td>
                         <td data-label="{{ trans('users.state') }}">{!! Html::image('countries/'. strtolower($user['country']) .'.svg','drzava', array('width' => '32px', 'height' => '32px', 'class' => 'flag')) !!}</td>
                         <td data-label="{{ trans('users.online') }}">{!! $onlineUsers[$index-1] == 'online' ? "<span class='green-dot'></span>" : ''!!}</td>
                         <td class="cell-actions">
                             <div class="btn-group dropleft">
                                 <button type="button" class="btn btn-outline-dark dropdown-toggle dropdown-toggle-split" id="dropdownMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                     <i class="fas fa-cog"></i>
                                 </button>
                                 <ul class="dropdown-menu" aria-labelledby="dropdownMenu">
                                     <a class="edit dropdown-item m-item" id="{{ $user['id'] }}" href="{{ route('lockUnlock', $user['id']) }}">
                                         @if($user['approved'])
                                             <i class="fas fa-lock"></i>
                                             {{ trans('users.lock') }}
                                         @else
                                             <i class="fas fa-unlock"></i>
                                             {{ trans('users.unlock') }}
                                         @endif
                                     </a>
                                     <div class="dropdown-divider"></div>
                                     <a class="edit dropdown-item m-item" id="{{ $user['id'] }}" href="{{ route('removeUser', $user['id']) }}">
                                         <i class="far fa-trash-alt remove"></i>
                                         {{ trans('offers.remove') }}
                                     </a>
                                 </ul>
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
@endsection
