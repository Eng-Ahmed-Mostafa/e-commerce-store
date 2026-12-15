<div class="main-content-wrap">
    <div class="flex items-center flex-wrap justify-between gap20 mb-27">
        <h3>Users</h3>
        <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
            <li>
                <a href="{{ route('admin.dashboard') }}">
                    <div class="text-tiny">Dashboard</div>
                </a>
            </li>
            <li>
                <i class="icon-chevron-right"></i>
            </li>
            <li>
                <div class="text-tiny">All User</div>
            </li>
        </ul>
    </div>

    <div class="wg-box">
        <div class="flex items-center justify-between gap10 flex-wrap">
            <div class="wg-filter flex-grow">
                <form class="form-search">
                    <fieldset class="name">
                        <input type="text" placeholder="Search here..." class="" name="name" tabindex="2"
                            value="" aria-required="true" required="">
                    </fieldset>
                    <div class="button-submit">
                        <button class="" type="submit"><i class="icon-search"></i></button>
                    </div>
                </form>
            </div>

        </div>
        <div class="wg-table table-all-user">

            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th class="text-center">Total Orders</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>{{ $loop->iteration + $users->firstItem() - 1 }}</td>
                                <td class="pname">
                                    <div class="image">
                                        @if ($user->image)
                                            <img src="{{ \App\Support\Media::url($user->image) }}" alt="{{ $user->name }}"
                                                class="image">
                                        @else
                                            <img src="{{ asset('storage/users/user.png') }}" alt="Default User Image"
                                                class="image">
                                        @endif

                                    </div>
                                    <div class="name">
                                        <a href="#" class="body-title-2">{{ $user->name }}</a>
                                        <div class="text-tiny mt-3">{{ strtoupper(substr($user->role, 0, 3)) }}</div>
                                    </div>
                                </td>
                                <td>{{ $user->phone ?? '-' }}</td>
                                <td>{{ $user->email }}</td>
                                <td class="text-center"><a href="#"
                                        target="_blank">{{ $user->orders->count() }}</a></td>
                        @endforeach

                    </tbody>
                </table>
            </div>

        </div>
        <div class="divider"></div>
        <div class="flex items-center justify-between flex-wrap gap10 wgp-pagination">
            {{ $users->links('livewire::bootstrap') }}
        </div>
    </div>
</div>
