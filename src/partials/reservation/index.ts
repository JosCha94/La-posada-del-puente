import { flatpickrRender } from '../../libs/flactpickr/'

const getBookingURL = ({
  entry,
  output,
  people = '1'
}: {
  entry: string
  output: string
  people: string
}) => `https://www.booking.com/searchresults.es.html?aid=318615&label=Spanish_Peru_ES_PE_21461597905-Q83gMTqCSwiti2LoGvWN_wS640819081119%3Apl%3Ata%3Ap1%3Ap2%3Aac%3Aap%3Aneg%3Afi%3Atidsa-912298700281%3Alp9186215%3Ali%3Adec%3Adm%3Aag21461597905%3Acmp340116865&no_rooms=1&srpvid=7cec8981ef7300c6&highlighted_hotels=10849564&checkin=${entry}&redirected=1&city=-337471&hlrd=with_av&group_adults=${people}&source=hotel&group_children=0&checkout=${output}&keep_landing=1&sid=bd6ae170374d29f2bb3413625dc166fa#hotelTmpl`

const formatDateWith_ = (date: string, separator: string) => {
  const [day, month, year] = date.split(separator)
  return `${year}-${month}-${day}`
}

export const initReservationForm = () => {
  flatpickrRender('[name="entry"]')
  flatpickrRender('[name="output"]')


  const form = document.querySelector<HTMLFormElement>('#reservation')
  if (!form) return

  form.addEventListener('submit', (e) => {
    e.preventDefault()

    const formData = new FormData(form)

    //@ts-ignore
    const data = Object.fromEntries(formData)

    const { entry, output, people } = data as { entry: string, output: string, people: string }

    if (!entry) return alert('Ingresa una fecha de LLEGADA.')
    if (!output) return alert('Ingresa una fecha de SALIDA.')
    if (!people) return alert('Ingresa la cantidad de HUÉSPEDES.')

    const entryDate = formatDateWith_(entry, '/')
    const outputDate = formatDateWith_(output, '/')
    if (Date.parse(outputDate) <= Date.parse(entryDate)) return alert('La fecha de Salida debe ser mayor a la fecha de llegada')


    const bookingURL = getBookingURL({
      entry: entryDate,
      output: outputDate,
      people
    })

    // open in new tab
    window.open(bookingURL, '_blank')

  })
}

initReservationForm()