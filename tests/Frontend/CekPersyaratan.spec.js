import { mount } from '@vue/test-utils';
import CekPersyaratan from '../../resources/js/components/CekPersyaratan.vue';

// Data contoh dibuat ulang di setiap test supaya tidak ada state yang terbawa
function buatItems() {
  return [
    { id: 1, nama: 'Izin Praktik Dokter', nama_opd: 'Dinas Kesehatan', durasi: '3 hari', biaya: 'Gratis', dasar_hukum: 'Perwali 1', formulir_url: '#', syarat: ['KTP', 'Ijazah', 'STR'] },
    { id: 2, nama: 'IMB Bangunan', nama_opd: 'Dinas PUPR', durasi: '7 hari', biaya: 'Rp 100.000', dasar_hukum: 'Perda 2', formulir_url: '#', syarat: ['KTP', 'Denah'] },
    { id: 3, nama: 'Izin Reklame', nama_opd: 'Dinas PUPR', durasi: '5 hari', biaya: 'Rp 50.000', dasar_hukum: 'Perda 3', formulir_url: '#', syarat: [] },
  ];
}

function pasang(items) {
  return mount(CekPersyaratan, { propsData: { items: items } });
}

describe('CekPersyaratan.vue', () => {
  test('data kosong menampilkan pesan belum ada data tanpa panel pencarian', () => {
    const w = pasang([]);
    expect(w.text()).toContain('Belum ada data persyaratan izin.');
    expect(w.find('input[type="text"]').exists()).toBe(false);
    expect(w.vm.selectedItem).toBeNull();
  });

  test('tautan WhatsApp memakai prop waUrl', () => {
    const w = mount(CekPersyaratan, { propsData: { items: buatItems(), waUrl: 'https://wa.me/628111?text=Halo' } });
    const tautan = w.findAll('a').filter(a => a.attributes('href') === 'https://wa.me/628111?text=Halo');
    expect(tautan).toHaveLength(1);
  });

  test('tautan WhatsApp disembunyikan jika waUrl kosong', () => {
    const w = pasang(buatItems());
    expect(w.html()).not.toContain('wa.me');
    expect(w.text()).not.toContain('Tanya Petugas via WA');
  });

  test('data berisi menampilkan semua izin dan memilih izin pertama otomatis', () => {
    const w = pasang(buatItems());
    expect(w.text()).toContain('Izin Praktik Dokter');
    expect(w.text()).toContain('IMB Bangunan');
    expect(w.text()).toContain('Izin Reklame');
    expect(w.vm.selectedItem.id).toBe(1);
    expect(w.text()).toContain('Checklist Kelengkapan Dokumen');
  });

  test('pencarian teks hanya menampilkan izin yang cocok', async () => {
    const w = pasang(buatItems());
    w.vm.searchQuery = 'bangunan';
    await w.vm.$nextTick();
    expect(w.vm.filteredItems.map(i => i.id)).toEqual([2]);
  });

  test('pencarian juga mencocokkan nama OPD tanpa membedakan huruf besar kecil', async () => {
    const w = pasang(buatItems());
    w.vm.searchQuery = 'DINAS pupr';
    await w.vm.$nextTick();
    expect(w.vm.filteredItems.map(i => i.id)).toEqual([2, 3]);
  });

  test('pencarian tanpa hasil menampilkan pesan kosong', async () => {
    const w = pasang(buatItems());
    w.vm.searchQuery = 'tidak-ada-izin-ini';
    await w.vm.$nextTick();
    expect(w.vm.filteredItems).toHaveLength(0);
    expect(w.text()).toContain('Tidak ditemukan izin yang cocok');
  });

  test('daftar kategori berisi Semua dan nama OPD unik', () => {
    const w = pasang(buatItems());
    expect(w.vm.categories).toEqual(['Semua', 'Dinas Kesehatan', 'Dinas PUPR']);
  });

  test('filter per OPD hanya menampilkan izin dari OPD tersebut', async () => {
    const w = pasang(buatItems());
    w.vm.selectedCategory = 'Dinas PUPR';
    await w.vm.$nextTick();
    expect(w.vm.filteredItems.map(i => i.id)).toEqual([2, 3]);
  });

  test('klik tombol kategori mengubah filter', async () => {
    const w = pasang(buatItems());
    const tombol = w.findAll('button').filter(b => b.text() === 'Dinas Kesehatan').at(0);
    await tombol.trigger('click');
    expect(w.vm.selectedCategory).toBe('Dinas Kesehatan');
    expect(w.vm.filteredItems).toHaveLength(1);
  });

  test('getKategori memakai nama_opd, lalu kategori, lalu string kosong', () => {
    const w = pasang([]);
    expect(w.vm.getKategori({ nama_opd: 'Dinas A', kategori: 'Lama' })).toBe('Dinas A');
    expect(w.vm.getKategori({ nama_opd: '', kategori: 'Lama' })).toBe('Lama');
    expect(w.vm.getKategori({ nama_opd: null })).toBe('');
    expect(w.vm.getKategori({})).toBe('');
  });

  test('klik izin menampilkan daftar persyaratannya', async () => {
    const w = pasang(buatItems());
    w.vm.selectItem(w.vm.items[1]);
    await w.vm.$nextTick();
    expect(w.vm.selectedItem.id).toBe(2);
    expect(w.text()).toContain('Denah');
    expect(w.findAll('input[type="checkbox"]')).toHaveLength(2);
  });

  test('centang persyaratan menambah progres dan pindah izin mereset centang', async () => {
    const w = pasang(buatItems());
    await w.vm.$nextTick(); // tunggu watcher pemilihan izin awal selesai (mereset centang)
    await w.findAll('input[type="checkbox"]').at(0).setChecked(true);
    expect(w.vm.checkedCount).toBe(1);
    expect(w.vm.progressPercentage).toBe(33);

    w.vm.selectItem(w.vm.items[1]);
    await w.vm.$nextTick();
    expect(w.vm.checkedCount).toBe(0);
    expect(w.vm.progressPercentage).toBe(0);
  });

  test('izin tanpa persyaratan tidak error dan progres 0', async () => {
    const w = pasang(buatItems());
    w.vm.selectItem(w.vm.items[2]);
    await w.vm.$nextTick();
    expect(w.findAll('input[type="checkbox"]')).toHaveLength(0);
    expect(w.vm.progressPercentage).toBe(0);
    expect(w.text()).toContain('0 dari 0 Siap');
  });
  test('tombol unduh formulir memakai alamat unduh dan disembunyikan jika kosong', async () => {
    const items = buatItems();
    items[0].formulir_unduh_url = 'http://x.test/uploads/formulir/sip.pdf';
    const w = pasang(items);
    const tautan = () => w.findAll('a').filter(a => a.text().includes('Berkas / Formulir Terkait'));

    expect(tautan()).toHaveLength(1);
    expect(tautan().at(0).attributes('href')).toBe('http://x.test/uploads/formulir/sip.pdf');

    w.vm.selectItem(w.vm.items[1]);
    await w.vm.$nextTick();
    expect(tautan()).toHaveLength(0);
  });

  test('pencarian menemukan izin dari singkatannya', async () => {
    const items = buatItems();
    items[0].singkatan = 'SIPD';
    const w = pasang(items);

    w.vm.searchQuery = 'sipd';
    await w.vm.$nextTick();

    expect(w.vm.filteredItems.map(i => i.nama)).toEqual(['Izin Praktik Dokter']);
  });
});
