import { flatpickrRender } from '../../libs/flactpickr/'

const getBookingURL = ({
  entry,
  output,
  people = '1'
}: {
  entry: string
  output: string
  people: string
}) => `https://www.booking.com/searchresults.es.html?ss=Arequipa&ssne=Arequipa&ssne_untouched=Arequipa&highlighted_hotels=10849564&hp_sbox=1&label=Spanish_Peru_ES_PE_21461597905-Q83gMTqCSwiti2LoGvWN_wS640819081119%3Apl%3Ata%3Ap1%3Ap2%3Aac%3Aap%3Aneg%3Afi%3Atidsa-912298700281%3Alp9186215%3Ali%3Adec%3Adm%3Aag21461597905%3Acmp340116865&sid=bf29d3003ff6e8fd5e4fcf1afbde429e&aid=318615&lang=es&sb=1&src_elem=sb&src=hotel&dest_id=-337471&dest_type=city&checkin=${entry}&checkout=${output}&group_adults=${people}&no_rooms=1&`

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