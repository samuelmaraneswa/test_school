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
import { initCRUDKurikulumMerdeka } from "./admin/struktur-kurikulum/crud.js";
import { initSearchKurikulumMerdeka } from "./admin/struktur-kurikulum/search.js";
import { initTableKurikulumMerdeka } from "./admin/struktur-kurikulum/table.js";
import { initCRUDTahunAjaran } from "./admin/tahun_ajaran/crud.js";
import { initSearch } from "./admin/tahun_ajaran/search.js";
import { initTable } from "./admin/tahun_ajaran/table.js";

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

  // struktur kurikulum
  initCRUDKurikulumMerdeka()
  initTableKurikulumMerdeka()
  initSearchKurikulumMerdeka()

  // struktur kurikulum
  initCRUDGuruMapel()
}