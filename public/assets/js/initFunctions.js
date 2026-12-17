import { initCRUDGuruMapel } from "./admin/guru-mapel/crud.js";
import { initCRUDKelas } from "./admin/kelas/crud.js";
import { initSearchKelas } from "./admin/kelas/search.js";
import { initTableKelas } from "./admin/kelas/table.js";
import { initCRUDMapel } from "./admin/mapel/crud.js";
import { initSearchMapel } from "./admin/mapel/search.js";
import { initTableMapel } from "./admin/mapel/table.js";
import { initCRUDPegawai } from "./admin/pegawai/crud.js";
import { loadPegawai } from "./admin/pegawai/loadPegawai.js";
import { initSearchPegawai } from "./admin/pegawai/pegawaiSearch.js";
import { initPegawaiState } from "./admin/pegawai/statePegawai.js";
import { initCRUDSemester } from "./admin/semester/crud.js";
import { initSearchSemester } from "./admin/semester/search.js";
import { initTableSemester } from "./admin/semester/table.js";
import { initCRUDKurikulumMerdeka } from "./admin/kurikulum-merdeka/crud.js";
import { initSearchKurikulumMerdeka } from "./admin/kurikulum-merdeka/search.js";
import { initTableKurikulumMerdeka } from "./admin/kurikulum-merdeka/table.js";
import { initCRUDTahunAjaran } from "./admin/tahun_ajaran/crud.js";
import { initSearch } from "./admin/tahun_ajaran/search.js";
import { initTable } from "./admin/tahun_ajaran/table.js";
import { initTableGuruMapel } from "./admin/guru-mapel/table.js";
import { initSearchGuruMapel } from "./admin/guru-mapel/search.js";
import { initCRUDRiwayatJabatan } from "./admin/riwayat-jabatan/crud.js";
import { initTableRiwayatJabatan } from "./admin/riwayat-jabatan/table.js";
import { initSearchRiwayatJabatan } from "./admin/riwayat-jabatan/search.js";
import { initCRUDRiwayatPenugasan } from "./admin/riwayat-penugasan/crud.js";
import { initTableRiwayatPenugasan } from "./admin/riwayat-penugasan/table.js";
import { initSearchRiwayatPenugasan } from "./admin/riwayat-penugasan/search.js";
import { initCRUDJadwalPelajaran } from "./admin/jadwal-pelajaran/crud.js";
import { initTableJadwalPelajaran } from "./admin/jadwal-pelajaran/table.js";

export function initFunctions(){
  // pegawai
  if(document.querySelector('[data-admin-pegawai-table]') || document.querySelector('[data-form-register-pegawai]')){
    initPegawaiState()
    loadPegawai()
    initCRUDPegawai()
    initSearchPegawai() 
  }

  // tahun ajaran
  initTable()
  initCRUDTahunAjaran()
  initSearch()

  // semester
  initCRUDSemester()
  initTableSemester()
  initSearchSemester()

  // kelas
  initCRUDKelas()
  initTableKelas()
  initSearchKelas()

  // mapel
  initCRUDMapel()
  initTableMapel()
  initSearchMapel()

  // kurikulum merdeka
  initCRUDKurikulumMerdeka()
  initTableKurikulumMerdeka()
  initSearchKurikulumMerdeka()

  // guru mapel
  initCRUDGuruMapel()
  initTableGuruMapel()
  initSearchGuruMapel()

  // riwayat jabatan
  initCRUDRiwayatJabatan()
  initTableRiwayatJabatan()
  initSearchRiwayatJabatan()

  // riwayat penugasan
  initCRUDRiwayatPenugasan()
  initTableRiwayatPenugasan()
  initSearchRiwayatPenugasan()

  // riwayat penugasan
  initCRUDJadwalPelajaran()
  initTableJadwalPelajaran()
}