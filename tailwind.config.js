module.exports = {
  mode: 'jit',
  purge: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './resources/**/*.vue'
  ],
  darkMode: 'class', // or 'media' or 'class'
  theme: {
    extend: {
      colors: {
        primary: '#5C26CF',
        facebook: '#3B5998',
        twitter: '#1DA1F2',
        github: '#333333',
        apple: '#000000'
      }
    }
  },
  variants: {
    extend: {}
  },
  plugins: []
}
