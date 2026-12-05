import { mount } from '@vue/test-utils';
import PetaPotensi from '../../resources/js/components/PetaPotensi.vue';

function buatPoints() {
  return [
    { id: 1, nama: 'Hotel Waterfront', sektor: 'Pariwisata', nilai: 'Rp 10 M', lat: -4.01, lng: 119.62, warna: '#ff0000' },
    { id: 2, nama: 'Cold Storage', sektor: 'Perikanan', nilai: 'Rp 5 M', lat: -4.02, lng: 119.63 },
    { id: 3, nama: 'Resort Pantai', sektor: 'Pariwisata', nilai: 'Rp 8 M', lat: -4.03, lng: 119.64 },
  ];
}

// Library Leaflet dipalsukan: yang dicek hanya pemanggilannya
function pasangLeaflet() {
  const markers = [];
  const map = { setView: jest.fn(), removeLayer: jest.fn(), remove: jest.fn() };
  map.setView.mockReturnValue(map);

  global.L = {
    map: jest.fn(() => map),
    tileLayer: jest.fn(() => ({ addTo: jest.fn() })),
    circleMarker: jest.fn(() => {
      const handlers = {};
      const marker = {
        addTo: jest.fn(() => marker),
        bindPopup: jest.fn(),
        on: jest.fn((evt, fn) => { handlers[evt] = fn; }),
        klik: () => handlers.click(),
      };
      markers.push(marker);
      return marker;
    }),
  };
  return { map, markers };
}

// IntersectionObserver palsu: langsung dianggap terlihat saat observe()
function pasangObserver() {
  global.IntersectionObserver = jest.fn(function (callback) {
    this.observe = () => callback([{ isIntersecting: true }]);
    this.disconnect = jest.fn();
  });
}

function pasang(points) {
  return mount(PetaPotensi, { propsData: { points: points } });
}

beforeEach(() => {
  pasangObserver();
});

afterEach(() => {
  delete global.L;
  delete global.IntersectionObserver;
  jest.restoreAllMocks();
});

describe('PetaPotensi.vue', () => {
  test('points kosong tanpa pusat tetap ter-render tanpa membuat peta dan marker', () => {
    const { markers } = pasangLeaflet();
    const w = pasang([]);
    expect(w.exists()).toBe(true);
    expect(w.vm.sektorList).toEqual(['Semua']);
    expect(global.L.map).not.toHaveBeenCalled();
    expect(markers).toHaveLength(0);
  });

  test('pusat peta memakai prop center dari Settings jika diisi', () => {
    const { map } = pasangLeaflet();
    mount(PetaPotensi, { propsData: { points: buatPoints(), center: [-4.5, 119.9], zoom: 12 } });
    expect(map.setView).toHaveBeenCalledWith([-4.5, 119.9], 12);
  });

  test('tanpa prop center, pusat peta memakai titik valid pertama', () => {
    const { map } = pasangLeaflet();
    pasang([{ id: 9, nama: 'Tanpa', sektor: 'X', lat: null, lng: null }].concat(buatPoints()));
    expect(map.setView).toHaveBeenCalledWith([-4.01, 119.62], 13);
  });

  test('jumlah marker sama dengan jumlah titik', () => {
    const { markers } = pasangLeaflet();
    pasang(buatPoints());
    expect(global.L.circleMarker).toHaveBeenCalledTimes(3);
    expect(markers).toHaveLength(3);
  });

  test('marker memakai warna titik atau warna bawaan', () => {
    pasangLeaflet();
    pasang(buatPoints());
    const opsi = global.L.circleMarker.mock.calls.map(c => c[1].fillColor);
    expect(opsi).toEqual(['#ff0000', '#0B57D0', '#0B57D0']);
  });

  test('daftar sektor unik dan hitungan per sektor', () => {
    pasangLeaflet();
    const w = pasang(buatPoints());
    expect(w.vm.sektorList).toEqual(['Semua', 'Pariwisata', 'Perikanan']);
    expect(w.vm.getCount('Semua')).toBe(3);
    expect(w.vm.getCount('Pariwisata')).toBe(2);
    expect(w.vm.getCount('Perikanan')).toBe(1);
  });

  test('filter sektor menghapus marker lama dan menggambar ulang yang sesuai', () => {
    const { map } = pasangLeaflet();
    const w = pasang(buatPoints());
    global.L.circleMarker.mockClear();

    w.vm.filterSektor('Perikanan');

    expect(map.removeLayer).toHaveBeenCalledTimes(3);
    expect(global.L.circleMarker).toHaveBeenCalledTimes(1);
    expect(w.vm.activeSektor).toBe('Perikanan');
  });

  test('klik marker menampilkan detail titik dan tombol tutup menyembunyikannya', async () => {
    const { markers } = pasangLeaflet();
    const w = pasang(buatPoints());

    markers[1].klik();
    await w.vm.$nextTick();
    expect(w.vm.selectedPoint.nama).toBe('Cold Storage');
    expect(w.text()).toContain('Cold Storage');

    const tutup = w.findAll('button').filter(b => b.text().includes('Tutup')).at(0);
    await tutup.trigger('click');
    expect(w.vm.selectedPoint).toBeNull();
  });

  test('tanpa library Leaflet tidak error dan hanya memberi peringatan', () => {
    const warn = jest.spyOn(console, 'warn').mockImplementation(() => {});
    const w = pasang(buatPoints());
    expect(w.exists()).toBe(true);
    expect(warn).toHaveBeenCalled();
    expect(w.vm.map).toBeNull();
  });

  test('peta baru dibuat sekali saat elemen terlihat', () => {
    pasangLeaflet();
    pasang(buatPoints());
    expect(global.L.map).toHaveBeenCalledTimes(1);
  });

  test('peta dibersihkan saat komponen dihancurkan', () => {
    const { map } = pasangLeaflet();
    const w = pasang(buatPoints());
    w.destroy();
    expect(map.remove).toHaveBeenCalledTimes(1);
  });

  test('titik tanpa koordinat dilewati tanpa error dan tidak dihitung', () => {
    const { markers } = pasangLeaflet();
    const points = buatPoints().concat([
      { id: 4, nama: 'Tanpa Koordinat', sektor: 'Pariwisata', nilai: '-' },
      { id: 5, nama: 'Koordinat Kosong', sektor: 'Pariwisata', nilai: '-', lat: '', lng: null },
      { id: 6, nama: 'Sektor Hantu', sektor: 'Hantu', nilai: '-', lat: null, lng: null },
    ]);

    const wrapper = pasang(points);

    expect(markers).toHaveLength(3);
    expect(global.L.circleMarker).toHaveBeenCalledTimes(3);
    expect(wrapper.vm.sektorList).toEqual(['Semua', 'Pariwisata', 'Perikanan']);
    expect(wrapper.vm.getCount('Semua')).toBe(3);
    expect(wrapper.vm.getCount('Pariwisata')).toBe(2);
  });


  test('tautan katalog di popup memakai alamat dari prop katalogUrl', () => {
    const { markers } = pasangLeaflet();
    mount(PetaPotensi, { propsData: { points: buatPoints(), katalogUrl: 'http://x.test/sub/investasi' } });
    expect(markers[0].bindPopup.mock.calls[0][0]).toContain('href="http://x.test/sub/investasi"');
  });

  test('koordinat berupa teks angka tetap dianggap valid', () => {
    const { markers } = pasangLeaflet();
    pasang([{ id: 1, nama: 'A', sektor: 'X', nilai: '-', lat: '-4.01', lng: '119.62' }]);

    expect(markers).toHaveLength(1);
  });

  test('tautan katalog di popup memakai investasiUrl dari props', () => {
    const { markers } = pasangLeaflet();
    mount(PetaPotensi, { propsData: { points: buatPoints(), investasiUrl: '/website/investasi' } });

    expect(markers[0].bindPopup.mock.calls[0][0]).toContain('href="/website/investasi"');
  });
});
