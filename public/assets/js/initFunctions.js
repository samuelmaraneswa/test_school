import { initCRUDPegawai } from "./admin/pegawai/crud.js";
import { loadPegawai } from "./admin/pegawai/loadPegawai.js";
import { initSearchPegawai } from "./admin/pegawai/pegawaiSearch.js";
import { initPegawaiState } from "./admin/pegawai/statePegawai.js";
import { initCRUDTahunAjaran } from "./admin/tahun_ajaran/crud.js";
import { initSearch } from "./admin/tahun_ajaran/search.js";
import { initTable } from "./admin/tahun_ajaran/table.js";

export function initFunctions(){
  // pegawai
  initPegawaiState()
  loadPegawai()
  initCRUDPegawai()
  initSearchPegawai()

  // tahun ajaran
  initTable()
  initCRUDTahunAjaran()
  initSearch()
}