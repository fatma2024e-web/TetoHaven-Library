const { createApp } = Vue;

createApp({
  data() {
    return {
      searchQuery: '',
      showFavorites: false,
      currentBook: {},

      books: [
        {
          id: 1,
          title: 'إيكادولي',
          author: 'حنان لاشين',
          image: 'book/Screenshot 2025-09-17 153915.png',
          pdf: 'book/2017 إيكادولي.pdf',
          description: 'قد تكون الكلمات وكل الكتابات ميتة...',
          rating: 4,
          isFavorite: false
        },
        {
          id: 2,
          title: 'أوبال',
          author: 'حنان لاشين',
          image: 'book/Screenshot 2025-09-17 155717.png',
          pdf: 'book/2018 أوبال.pdf',
          description: 'زمرة من الخيول كانت تركض فى تناسق بديع ...',
          rating: 5,
          isFavorite: true
        },
        {
          id: 3,
          title: 'أمانوس',
          author: 'حنان لاشين',
          image: 'book/Screenshot 2025-09-17 162816.png',
          pdf: 'book/2019 أمانوس.pdf',
          description: 'إن كنت تتابع معنا سلسلة مملكة البلاغة ...',
          rating: 3,
          isFavorite: false
        },
        {
          id: 4,
          title: 'كويكول',
          author: 'حنان لاشين',
          image: 'book/Screenshot 2025-09-17 164102.png',
          pdf: 'book/2020 كويكول.pdf',
          description: 'مرحبا أيها المحارب ...',
          rating: 4,
          isFavorite: false
        }
      ]
    };
  },

  computed: {
    filteredBooks() {
      return this.books.filter(book =>
        book.title.includes(this.searchQuery) ||
        book.author.includes(this.searchQuery)
      );
    },

    displayedBooks() {
      return this.showFavorites
        ? this.filteredBooks.filter(book => book.isFavorite)
        : this.filteredBooks;
    }
  },

  methods: {
    openBook(book) {
      this.currentBook = book;
      const modal = new bootstrap.Modal(document.getElementById('bookModal'));
      modal.show();
    },

    toggleFavorite(book) {
      book.isFavorite = !book.isFavorite;
    }
  }
}).mount('#app');
