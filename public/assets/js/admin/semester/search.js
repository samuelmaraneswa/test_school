import { initTableSemester } from "./table.js"

export function initSearchSemester(){
  const form = document.querySelector('[data-search-form="semester"]')
  if(!form) return

  const input = form.querySelector('[data-search-input]')
  const iconX = form.querySelector('[data-action="clear-input"]')
  const suggestion = form.querySelector('[data-search-suggestion]')
  if(!input || !iconX || !suggestion) return

  let activeIndex = -1

  form.addEventListener('submit', (e) => {
    e.preventDefault()

    const keyword = input.value.trim()

    const url = new URL(window.location.href)
    keyword ? url.searchParams.set('keyword', keyword) : url.searchParams.delete('keyword')

    url.searchParams.delete('page')

    history.pushState(null, '', url)

    suggestion.classList.add('hidden')

    initTableSemester(1, keyword)
  })

  input.addEventListener('input', async () => {
    iconX.classList.remove('hidden')

    const keyword = input.value.trim()
    if(!keyword){
      iconX.classList.add('hidden')
      suggestion.classList.add('hidden')
      return
    }

    suggestion.classList.remove('hidden')

    try{
      const res = await fetch(`${BASE_URL}/admin/semester/search?keyword=${encodeURIComponent(keyword)}`)
      const data = await res.json()
      // console.log(data)

      if(data.semester.length === 0){
        suggestion.classList.remove('hidden')

        suggestion.innerHTML = `
          <div class="text-gray-400 px-3 py-2">
            Data semester tidak ada.
          </div>
        `
        return
      }

      if(input.value.trim() !== keyword) return

      suggestion.innerHTML = data.semester.map(item => {
        const label = `${item.nama} - ${item.tahun_ajaran}`

        const regex = new RegExp(`(${keyword})`, 'ig')
        const highlightedLabel = label.replace(regex, '<strong>$1</strong>')

        return `
          <div class="px-3 py-2 cursor-pointer hover:bg-gray-100 border border-b border-gray-300" data-keyword="${label}">
            ${highlightedLabel}
          </div>
        `
      }).join('')
    }catch(err){
      console.error(err)
    }
  })

  suggestion.addEventListener('click', (e) => {
    const item = e.target.closest('[data-keyword]')
    if(!item) return

    const keyword = item.dataset.keyword

    input.value = keyword
    suggestion.classList.add('hidden')

    const url = new URL(window.location.href)
    url.searchParams.set('keyword', keyword)
    url.searchParams.delete('page')

    history.pushState(null, '', url)

    initTableSemester(1, keyword)
  })

  input.addEventListener('keydown', (e) => {
    const items = suggestion.querySelectorAll('[data-keyword]')

    if(e.key === 'ArrowDown'){
      e.preventDefault()

      activeIndex = (activeIndex + 1) % items.length
      
      items.forEach(item => item.classList.remove('bg-gray-100'))
      items[activeIndex].classList.add('bg-gray-100')

      items[activeIndex].scrollIntoView({
        block: 'nearest'
      })

      input.value = items[activeIndex].dataset.keyword
    }

    if(e.key === 'ArrowUp'){
      e.preventDefault()

      activeIndex = (activeIndex - 1 + items.length) % items.length

      items.forEach(item => item.classList.remove('bg-gray-100'))
      items[activeIndex].classList.add('bg-gray-100')

      items[activeIndex].scrollIntoView({block: 'nearest'})

      input.value = items[activeIndex].dataset.keyword
    }

    if(e.key === 'Escape'){
      activeIndex = -1
      suggestion.classList.add('hidden')
      suggestion.innerHTML = ''
    }
  })

  iconX.addEventListener('click', () => {
    input.value = ''
    input.focus()
    iconX.classList.add('hidden')
    suggestion.classList.add('hidden')

    const url = new URL(window.location.href)
    url.searchParams.delete('keyword')
    url.searchParams.delete('page')

    history.pushState(null, '', url)

    initTableSemester(1)
  })
}