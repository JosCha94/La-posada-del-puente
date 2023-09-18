// uno.config.ts
import { defineConfig } from 'unocss'
import presetUno from '@unocss/preset-uno'
import transformerDirectives from '@unocss/transformer-directives'
import presetAutoprefixer from 'unocss-preset-autoprefixer'

export default defineConfig({
  content: {
    filesystem: [
      './templates/**/*.php',
      './partials/**/*.php',
      './header.php',
      './footer.php',
      './single-habitacion.php'
    ]
  },
  presets: [
    presetUno(),
    presetAutoprefixer()
  ],
  // ...UnoCSS options

  rules: [
    [/^text-([\.\d]+)$/, ([_, num]) => ({ 'font-size': `calc(100vw * (${num} / var(--width-base)))` })],
    [/^leading-([\.\d]+)$/, ([_, num]) => ({ 'line-height': `calc(100vw * (${num} / var(--width-base)))` })],

    [/^w-([\.\d]+)$/, ([_, num]) => ({ width: `calc(100vw * (${num} / var(--width-base)))` })],
    [/^max-w-([\.\d]+)$/, ([_, num]) => ({ 'max-width': `calc(100vw * (${num} / var(--width-base)))` })],
    [/^min-w-([\.\d]+)$/, ([_, num]) => ({ 'min-width': `calc(100vw * (${num} / var(--width-base)))` })],
    [/^h-([\.\d]+)$/, ([_, num]) => ({ height: `calc(100vw * (${num} / var(--width-base)))` })],

    [/^min-h-([\.\d]+)$/, ([_, num]) => ({ 'min-height': `calc(100vw * (${num} / var(--width-base)))` })],

    [/^gap-([\.\d]+)$/, ([_, num]) => ({ gap: `calc(100vw * (${num} / var(--width-base)))` })],

    [/^gap-x-([\.\d]+)$/, ([_, num]) => ({ 'column-gap': `calc(100vw * (${num} / var(--width-base)))` })],

    [/^gap-y-([\.\d]+)$/, ([_, num]) => ({ 'row-gap': `calc(100vw * (${num} / var(--width-base)))` })],

    //border-radius
    [/^rounded-([\.\d]+)$/, ([_, num]) => ({ 'border-radius': `calc(100vw * (${num} / var(--width-base)))` })],
    [/^rounded-tl-([\.\d]+)$/, ([_, num]) => ({ 'border-top-left-radius': `calc(100vw * (${num} / var(--width-base)))` })],
    [/^rounded-t-([\.\d]+)$/, ([_, num]) => ({
      'border-top-right-radius': `calc(100vw * (${num} / var(--width-base)))`,
      'border-top-left-radius': `calc(100vw * (${num} / var(--width-base)))`,
    })],
    [/^rounded-l-([\.\d]+)$/, ([_, num]) => ({
      'border-top-left-radius': `calc(100vw * (${num} / var(--width-base)))`,
      'border-bottom-left-radius': `calc(100vw * (${num} / var(--width-base)))`
    })],
    [/^rounded-r-([\.\d]+)$/, ([_, num]) => ({
      'border-top-right-radius': `calc(100vw * (${num} / var(--width-base)))`,
      'border-bottom-right-radius': `calc(100vw * (${num} / var(--width-base)))`
    })],

    //postisitons
    [/^top-([\.\d]+)$/, ([_, num]) => ({ 'top': `calc(100vw * (${num} / var(--width-base)))` })],
    [/^left-([\.\d]+)$/, ([_, num]) => ({ 'left': `calc(100vw * (${num} / var(--width-base)))` })],
    [/^right-([\.\d]+)$/, ([_, num]) => ({ 'right': `calc(100vw * (${num} / var(--width-base)))` })],
    [/^bottom-([\.\d]+)$/, ([_, num]) => ({ 'bottom': `calc(100vw * (${num} / var(--width-base)))` })],

    //margins
    [/^m-([\.\d]+)$/, ([_, num]) => ({ 'margin': `calc(100vw * (${num} / var(--width-base)))` })],
    [/^mt-([\.\d]+)$/, ([_, num]) => ({ 'margin-top': `calc(100vw * (${num} / var(--width-base)))` })],
    [/^ml-([\.\d]+)$/, ([_, num]) => ({ 'margin-left': `calc(100vw * (${num} / var(--width-base)))` })],
    [/^mr-([\.\d]+)$/, ([_, num]) => ({ 'margin-right': `calc(100vw * (${num} / var(--width-base)))` })],
    [/^mb-([\.\d]+)$/, ([_, num]) => ({ 'margin-bottom': `calc(100vw * (${num} / var(--width-base)))` })],
    [/^mx-([\.\d]+)$/, ([_, num]) => ({
      'margin-left': `calc(100vw * (${num} / var(--width-base)))`,
      'margin-right': `calc(100vw * (${num} / var(--width-base)))`
    })],
    [/^my-([\.\d]+)$/, ([_, num]) => ({
      'margin-top': `calc(100vw * (${num} / var(--width-base)))`,
      'margin-bottom': `calc(100vw * (${num} / var(--width-base)))`
    })],

    //paddings
    [/^p-([\.\d]+)$/, ([_, num]) => ({ 'padding': `calc(100vw * (${num} / var(--width-base)))` })],
    [/^pt-([\.\d]+)$/, ([_, num]) => ({ 'padding-top': `calc(100vw * (${num} / var(--width-base)))` })],
    [/^pl-([\.\d]+)$/, ([_, num]) => ({ 'padding-left': `calc(100vw * (${num} / var(--width-base)))` })],
    [/^pr-([\.\d]+)$/, ([_, num]) => ({ 'padding-right': `calc(100vw * (${num} / var(--width-base)))` })],
    [/^pb-([\.\d]+)$/, ([_, num]) => ({ 'padding-bottom': `calc(100vw * (${num} / var(--width-base)))` })],
    [/^px-([\.\d]+)$/, ([_, num]) => ({
      'padding-left': `calc(100vw * (${num} / var(--width-base)))`,
      'padding-right': `calc(100vw * (${num} / var(--width-base)))`
    })],
    [/^py-([\.\d]+)$/, ([_, num]) => ({
      'padding-top': `calc(100vw * (${num} / var(--width-base)))`,
      'padding-bottom': `calc(100vw * (${num} / var(--width-base)))`
    })],

    //image
    // ['object-cover', { 'object-fit': 'cover' }],

    ['shadow', { 'box-shadow': '0px 8px 26px -1px rgba(0, 0, 0, 0.04);' }],
    ['mask', {
      // background: 'linear-gradient(180deg, rgba(0, 0, 0, 0.00) 25.52%, rgba(0, 0, 0, 0.70) 75.52%)',
      position: 'absolute',
      inset: 0,
      margin: 'auto'
    }]
  ],
  shortcuts: [
    {
      'page-title': 'text-28 md:text-54 leading-[110%] font-black uppercase font-Luxura',
      'section-title': 'text-28 md:text-48 font-black uppercase font-Luxura',
      'section-subtitle': 'text-28 leading-none uppercase',
      'paragraph': 'text-14 md:text-18 leading-[150%] font-DIN-next text-gray',

      //cards
      'card': 'shadow rounded-75 px-20 py-28 md:px-84 md:py-48',

      //buttons
      'btn': 'inline-flex w-fit rounded-full whitespace-nowrap font-bold px-84 py-24 text-20',
      'btn-normal': 'btn',
      'btn-small': 'px-24 py-10',
      'btn-small2': 'md:px-29 md:py-4 px-25 py-5 md:text-20 text-16',
      'btn-primary': 'btn bg-primary text-white hover:bg-brown2 hover:text-white',
      'btn-green': 'btn text-white bg-green hover:text-white hover:bg-green2',
      'btn-blue': 'btn text-white bg-blue !hover:text-white !hover:bg-blue2',
      'btn-white': 'btn text-primary bg-white hover:text-primary hover:bg-white',
      'btn-white-outline': ' border border-white text-white bg-transparent hover:text-green hover:bg-white',
      'btn-coffee': 'btn btn-small2 border border-coffee text-coffee hover:text-pink2 hover:bg-coffee font-normal',
      'btn-white2': 'btn btn-small2 border border-white text-white hover:text-pink2 hover:bg-white font-normal',
      'btn-pink2': 'btn btn-small2 border border-pink2 text-pink2 hover:text-white hover:bg-pink2 font-normal',
      'btn-pink3': 'btn btn-small2 border border-pink2 text-pink2 hover:text-coffee hover:bg-pink2 font-normal focus:text-coffee focus:bg-pink2',
      'btn-black': 'btn btn-small2 border border-black text-black hover:text-white hover:bg-black font-normal',



      //header
      'page-header': `fixed z-50 w-full text-white [&.is-open]:bg-green [&.is-scroll]:bg-green 
                      [&.is-scroll_.site-logo]:transform [&.is-scroll_.site-logo]:scale-70 [&_.site-logo]:transition-timer-500 
                      [&.is-scroll_.container]:py-2 [&_.container]:transition-timer-500`,
      'mobile-menu': `fixed top-100 z-40 bg-green w-full h-full text-white text-center flex flex-col
                      justify-center md:hidden transform translate-x-full [&.is-open]:translate-x-0
                      transition-timer-500`,

      //footer
      'footer-title': 'text-25 text-white leading-[150%] font-500 uppercase font-Wichita',

      //Custom
      'mask-dark': "before:content-[''] before:absolute before:w-full before:h-full before:bg-black before:bg-opacity-40",

      //Form
      'input-text': 'w-full leading-none font-DIN-next !rounded-24 h-80 shadow bg-white',
      'input-area': 'input-text !h-auto px-20 py-30',
    },

    [/^transition-timer-([\.\d]+)$/, ([, c]) => `transition-${c} transition-all`],
  ],
  theme: {
    colors: {
      primary: '#CD714E',
      orange: '#D7A043',
      blue: '#25659B',
      blue2: '#123553',
      green: '#316860',
      green2: '#1C403B',
      brown: '#CD714E',
      brown2: '#713D2A',
      gray: '#5A5A5A',
      gray2: '#E2E2E2',
      yellow: '#FFF3DF',
      pink2: '#ffb299',
      coffee: '#b75a41',
      coffee2: '#302621',
      coffee_light: '#a65a41',
      black: '#302621',
      white2: '#FFFFFF'
    },
    fontFamily: {
      'DIN-next': ['DIN-next', 'sans-serif'],
      'Heavy': ['Heavy', 'sans-serif'],
      'Luxura': ['Luxura', 'sans-serif'],
      'Wichita': ['Wichita', 'sans-serif'],
      'EBGaramond': ['EBGaramond', 'sans-serif'],
      'EBGaramond-Italic': ['EBGaramond Italic', 'sans-serif'],
      'EBGaramond-Bold': ['EBGaramond Bold', 'sans-serif'],
      'Helvetica': ['Helvetica', 'sans-serif'],
    },
    container: {
      center: true,
      padding: {
        DEFAULT: '2rem',
        md: 'calc(100vw * 138 / var(--width-base))',
        lg: 'calc(100vw * 138 / var(--width-base))',
        xl: 'calc(100vw * 138 / var(--width-base))',
        '2xl': 'calc(100vw * 138 / var(--width-base))',
        '3xl': 'calc(100vw * 138 / var(--width-base))',
        // '4xl': 'calc(100vw * 138 / var(--width-base))',
      },
      maxWidth: {
        // md: 'calc(100vw * 1654 / var(--width-base))'
        md: '100%'
      }
    }
  },
  transformers: [
    transformerDirectives(),
  ],

})