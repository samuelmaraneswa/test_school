import { initFunctions } from "./initFunctions.js"

function updateActiveMenu(url) {
  const links = document.querySelectorAll('[data-action="navigate-admin"]')

  const currentPath = new URL(url, window.location.origin).pathname
  const adminPath = new URL(`${BASE_URL}/admin`, window.location.origin).pathname

  links.forEach(link => {
    const linkPath = new URL(link.href, window.location.origin).pathname

    link.classList.remove('bg-white', 'text-black')

    const isActive = (
      linkPath === currentPath ||
      (
        linkPath !== adminPath &&
        currentPath.startsWith(linkPath + '/')
      )
    )

    if (isActive) {
      link.classList.add('bg-white', 'text-black')

      const submenuWrapper = link.closest('[data-submenu-wrapper]')

      if (submenuWrapper) {
        const submenu = submenuWrapper.querySelector('[data-submenu]')
        const toggle = submenuWrapper.querySelector('[data-action="toggle-submenu"]')

        submenu.classList.remove('hidden')

        const icon = toggle.querySelector('i')

        if (icon) {
          icon.classList.remove('fa-chevron-down')
          icon.classList.add('fa-chevron-up')
        }

        // Parent tidak diberi class aktif
        toggle.classList.remove('bg-white', 'text-black')
      }
    }
  })
}

export function initSidebar() {
  document.addEventListener('click', async (e) => {
    const link = e.target.closest('[data-action="navigate-admin"]')
    if (!link) return
// console.log('click')
    e.preventDefault()

    await navigateAdmin(link.href)
  })

  window.addEventListener('popstate', async () => {
    await navigateAdmin(window.location.href, false)
  })

  updateActiveMenu(window.location.href)
}

export async function navigateAdmin(url, push = true) {
  const adminContent = document.querySelector('[data-content="admin"]');
  if (!adminContent) return;

  const response = await fetch(url);
  const html = await response.text();

  const parser = new DOMParser();
  const doc = parser.parseFromString(html, 'text/html');

  const newContent = doc.querySelector('[data-content="admin"]');
  if (!newContent) return;

  adminContent.innerHTML = newContent.innerHTML;

  if (push) {
    history.pushState(null, '', url);
  }
  
  initFunctions()
  updateActiveMenu(url);
}