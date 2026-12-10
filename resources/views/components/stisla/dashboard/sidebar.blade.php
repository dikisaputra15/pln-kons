<div class="main-sidebar sidebar-style-2">
  <aside id="sidebar-wrapper" aria-label="Menu utama">
    <div class="sidebar-brand">
      <a href="{{ route('home') }}">{{ config('app.name') }}</a>
    </div>
    <div class="sidebar-brand sidebar-brand-sm">
      <a href="{{ route('home') }}" aria-label="Dashboard"><i class="fas fa-fire" aria-hidden="true"></i></a>
    </div>
    <ul class="sidebar-menu">
      <li class="menu-header">
        <a href="{{ route('home') }}" class="nav-link"><i class="fas fa-fire"></i><span>Dashboard</span></a>
      </li>
      <li class="menu-header">Data Master</li>
      <li @class(['dropdown', 'active' => request()->routeIs('tarifs.*', 'dayas.*', 'uids.*', 'units.*', 'users.*', 'roles.*', 'gis.*', 'jenispengadaans.*', 'satuans.*', 'kategoris.*', 'jenis.*', 'jenispekerjaans.*', 'subjenispekerjaans.*', 'penyambungans.*', 'dayapelanggans.*', 'programs.*', 'prks.*', 'pelaksanas.*', 'khs.*', 'kontraks.*')])>
        <a href="#" class="nav-link has-dropdown"><i class="fas fa-columns"></i> <span>Master</span></a>
        <ul class="dropdown-menu">
          <li @class(['active' => request()->routeIs('uids.*')])>
            <a class="nav-link" href="{{ route('uids.index') }}" @if(request()->routeIs('uids.*')) aria-current="true" @endif>UID</a>
          </li>
          <li @class(['active' => request()->routeIs('units.*')])>
            <a class="nav-link" href="{{ route('units.index') }}" @if(request()->routeIs('units.*')) aria-current="true" @endif>Unit</a>
          </li>
          @if (auth()->user()?->hasRole(\App\Models\User::ADMIN_ROLE, 'web'))
            <li @class(['active' => request()->routeIs('roles.*')])>
              <a class="nav-link" href="{{ route('roles.index') }}" @if(request()->routeIs('roles.*')) aria-current="true" @endif>Role</a>
            </li>
            <li @class(['active' => request()->routeIs('users.*')])>
              <a class="nav-link" href="{{ route('users.index') }}" @if(request()->routeIs('users.*')) aria-current="true" @endif>User</a>
            </li>
          @endif
          <li @class(['active' => request()->routeIs('tarifs.*')])>
            <a class="nav-link" href="{{ route('tarifs.index') }}" @if(request()->routeIs('tarifs.*')) aria-current="true" @endif>Tarif</a>
          </li>
          <li @class(['active' => request()->routeIs('dayas.*')])>
            <a class="nav-link" href="{{ route('dayas.index') }}" @if(request()->routeIs('dayas.*')) aria-current="true" @endif>Daya</a>
          </li>
          <li @class(['active' => request()->routeIs('gis.*')])>
            <a class="nav-link" href="{{ route('gis.index') }}" @if(request()->routeIs('gis.*')) aria-current="true" @endif>GI</a>
          </li>
          <li @class(['active' => request()->routeIs('jenispengadaans.*')])>
            <a class="nav-link" href="{{ route('jenispengadaans.index') }}" @if(request()->routeIs('jenispengadaans.*')) aria-current="true" @endif>Jenis Pengadaan</a>
          </li>
          <li @class(['active' => request()->routeIs('satuans.*')])>
            <a class="nav-link" href="{{ route('satuans.index') }}" @if(request()->routeIs('satuans.*')) aria-current="true" @endif>Satuan</a>
          </li>
          <li @class(['active' => request()->routeIs('kategoris.*')])>
            <a class="nav-link" href="{{ route('kategoris.index') }}" @if(request()->routeIs('kategoris.*')) aria-current="true" @endif>Kategori</a>
          </li>
          <li @class(['active' => request()->routeIs('jenis.*')])>
            <a class="nav-link" href="{{ route('jenis.index') }}" @if(request()->routeIs('jenis.*')) aria-current="true" @endif>Jenis</a>
          </li>
          <li @class(['active' => request()->routeIs('jenispekerjaans.*')])>
            <a class="nav-link" href="{{ route('jenispekerjaans.index') }}" @if(request()->routeIs('jenispekerjaans.*')) aria-current="true" @endif>Jenis Pekerjaan</a>
          </li>
          <li @class(['active' => request()->routeIs('subjenispekerjaans.*')])>
            <a class="nav-link" href="{{ route('subjenispekerjaans.index') }}" @if(request()->routeIs('subjenispekerjaans.*')) aria-current="true" @endif>Sub Jenis Pekerjaan</a>
          </li>
          <li @class(['active' => request()->routeIs('penyambungans.*')])>
            <a class="nav-link" href="{{ route('penyambungans.index') }}" @if(request()->routeIs('penyambungans.*')) aria-current="true" @endif>Penyambungan</a>
          </li>
          <li @class(['active' => request()->routeIs('dayapelanggans.*')])>
            <a class="nav-link" href="{{ route('dayapelanggans.index') }}" @if(request()->routeIs('dayapelanggans.*')) aria-current="true" @endif>Daya Pelanggan</a>
          </li>
          <li @class(['active' => request()->routeIs('programs.*')])>
            <a class="nav-link" href="{{ route('programs.index') }}" @if(request()->routeIs('programs.*')) aria-current="true" @endif>Program</a>
          </li>
          <li @class(['active' => request()->routeIs('prks.*')])>
            <a class="nav-link" href="{{ route('prks.index') }}" @if(request()->routeIs('prks.*')) aria-current="true" @endif>PRK</a>
          </li>
          <li @class(['active' => request()->routeIs('pelaksanas.*')])>
            <a class="nav-link" href="{{ route('pelaksanas.index') }}" @if(request()->routeIs('pelaksanas.*')) aria-current="true" @endif>Pelaksana</a>
          </li>
          <li @class(['active' => request()->routeIs('khs.*')])>
            <a class="nav-link" href="{{ route('khs.index') }}" @if(request()->routeIs('khs.*')) aria-current="true" @endif>KHS</a>
          </li>
          <li @class(['active' => request()->routeIs('kontraks.*')])>
            <a class="nav-link" href="{{ route('kontraks.index') }}" @if(request()->routeIs('kontraks.*')) aria-current="true" @endif>Kontrak</a>
        </li>
        </ul>
      </li>

      <li class="menu-header">Data Proses</li>
      <li @class(['dropdown', 'active' => request()->routeIs('trafogis.*', 'penyulangs.*', 'gardudistribusis.*', 'items.*', 'listtemplates.*', 'templates.*')])>
        <a href="#" class="nav-link has-dropdown"><i class="fas fa-th-large"></i> <span>Proses</span></a>
        <ul class="dropdown-menu">
          <li @class(['active' => request()->routeIs('trafogis.*')])>
            <a class="nav-link" href="{{ route('trafogis.index') }}" @if(request()->routeIs('trafogis.*')) aria-current="true" @endif>Trafo GI</a>
          </li>
          <li @class(['active' => request()->routeIs('penyulangs.*')])>
            <a class="nav-link" href="{{ route('penyulangs.index') }}" @if(request()->routeIs('penyulangs.*')) aria-current="true" @endif>Penyulang</a>
          </li>
          <li @class(['active' => request()->routeIs('gardudistribusis.*')])>
            <a class="nav-link" href="{{ route('gardudistribusis.index') }}" @if(request()->routeIs('gardudistribusis.*')) aria-current="true" @endif>Gardu Distribusi</a>
          </li>
          <li @class(['active' => request()->routeIs('items.*')])>
            <a class="nav-link" href="{{ route('items.index') }}" @if(request()->routeIs('items.*')) aria-current="true" @endif>Item</a>
          </li>
          <li @class(['active' => request()->routeIs('listtemplates.*')])>
            <a class="nav-link" href="{{ route('listtemplates.index') }}" @if(request()->routeIs('listtemplates.*')) aria-current="true" @endif>List Template</a>
          </li>
          <li @class(['active' => request()->routeIs('templates.*')])>
            <a class="nav-link" href="{{ route('templates.index') }}" @if(request()->routeIs('templates.*')) aria-current="true" @endif>Template</a>
          </li>
        </ul>
      </li>
       <li class="menu-header">Data Report</li>
      <li @class(['dropdown', 'active' => request()->routeIs('listrabs.*', 'rabs.*', 'stokmaterials.*', 'kontrakmaterials.*', 'keluarmasukmaterials.*')])>
        <a href="#" class="nav-link has-dropdown"><i class="far fa-file-alt"></i> <span>Report</span></a>
        <ul class="dropdown-menu">
          <li @class(['active' => request()->routeIs('listrabs.*')])>
            <a class="nav-link" href="{{ route('listrabs.index') }}" @if(request()->routeIs('listrabs.*')) aria-current="true" @endif>List RAB</a>
          </li>
          <li @class(['active' => request()->routeIs('rabs.*')])>
            <a class="nav-link" href="{{ route('rabs.index') }}" @if(request()->routeIs('rabs.*')) aria-current="true" @endif>RAB</a>
          </li>
          <li @class(['active' => request()->routeIs('stokmaterials.*')])>
            <a class="nav-link" href="{{ route('stokmaterials.index') }}" @if(request()->routeIs('stokmaterials.*')) aria-current="true" @endif>Stok Material</a>
          </li>
          <li @class(['active' => request()->routeIs('kontrakmaterials.*')])>
            <a class="nav-link" href="{{ route('kontrakmaterials.index') }}" @if(request()->routeIs('kontrakmaterials.*')) aria-current="true" @endif>Kontrak Material</a>
          </li>
          <li @class(['active' => request()->routeIs('keluarmasukmaterials.*')])>
            <a class="nav-link" href="{{ route('keluarmasukmaterials.index') }}" @if(request()->routeIs('keluarmasukmaterials.*')) aria-current="true" @endif>Keluar Masuk Material</a>
          </li>
        </ul>
      </li>

    </ul>
  </aside>
</div>
