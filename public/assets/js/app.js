import { initHeader } from "./header/mainHeader.js"
import { initToggleMenuAndSubMenu } from "./toggleMenuAndSubMenu.js"
import { initSidebar } from "./sidebar.js"
import { initFunctions } from "./initFunctions.js"
import "./auth/login.js"
import "./auth/changePassword.js"
import { toggleEye } from "./toggleEye.js"
import { handleImagePreview } from "./handleImagePreview.js"
import { initSearch } from "./admin/tahun_ajaran/search.js"

document.addEventListener('DOMContentLoaded', () => {
  initHeader()
  toggleEye()
  handleImagePreview()
  initToggleMenuAndSubMenu()
  initSidebar()
  initFunctions()
  initSearch()
})