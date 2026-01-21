<div class="btn-group">
    <div class="dropdown">
        <button aria-expanded="false" data-toggle="dropdown" class="btn btn-info dropdown-toggle " type="button">Filter Data <span class="caret"></span></button>
        <ul role="menu" class="dropdown-menu">
            <li><a href="{{ route('admin.walidataIndexPerluVerifikasi') }}"><i class="fas fa-exclamation-triangle"></i> Perlu Verifikasi</a></li>
            <li><a href="{{ route('admin.walidataIndexPublish') }}"><i class="fas fa-check-circle-o"></i> Publish</a></li>
            <li><a href="{{ route('admin.walidataIndexBelumPublish') }}"><i class="fas fa-times-circle-o"></i> Belum Publish</a></li>
            <li class="divider"></li>
            <li><a href="{{ route('admin.walidataIndex') }}"><i class="fa fa-bar-chart-o"></i> Semua Data</a></li>
        </ul>
    </div>
</div>