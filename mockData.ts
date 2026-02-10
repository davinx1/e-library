import { User, Book, UserRole, Borrowing } from './types';

export const INITIAL_USERS: User[] = [
  { id: '1', username: 'admin', email: 'admin@lumina.lib', role: UserRole.ADMIN, avatar: 'https://picsum.photos/seed/admin/100' },
  { id: '2', username: 'john_lib', email: 'john@lumina.lib', role: UserRole.LIBRARIAN, avatar: 'https://picsum.photos/seed/john/100' },
  { id: '3', username: 'reader_jane', email: 'jane@gmail.com', role: UserRole.READER, avatar: 'https://picsum.photos/seed/jane/100' },
];

export const INITIAL_BOOKS: Book[] = [
  {
    id: 'b1',
    title: 'Modern Library Practices in West Africa',
    author: 'Tunde Afolayan',
    isbn: '9780743273565',
    category: 'Library of Congress (LCC)',
    format: 'Print Books',
    section: 'General Collection',
    classificationCode: 'Z665.A4 2024',
    quantity: 5,
    available: 3,
    description: 'A comprehensive guide to managing academic libraries in the Nigerian context.',
    coverImage: 'https://picsum.photos/seed/library/400/600'
  },
  {
    id: 'b2',
    title: 'The Constitution of the Federal Republic of Nigeria',
    author: 'Government Press',
    isbn: '9780451524935',
    category: 'Moys Classification Scheme (Law)',
    format: 'Print Books',
    section: 'Government Publications',
    classificationCode: 'KNG171 .A31',
    quantity: 10,
    available: 10,
    description: 'The supreme law of Nigeria.',
    coverImage: 'https://picsum.photos/seed/law/400/600'
  },
  {
    id: 'b3',
    title: 'Clinical Medicine in Tropical Regions',
    author: 'Dr. Ngozi Okonjo',
    isbn: '9780141439518',
    category: 'National Library of Medicine (NLM)',
    format: 'Electronic Books (E-books)',
    section: 'Reference Section',
    classificationCode: 'WC 680 .O4 2023',
    quantity: 8,
    available: 8,
    description: 'A digital reference for medical students across Nigeria.',
    coverImage: 'https://picsum.photos/seed/medicine/400/600'
  },
  {
    id: 'b4',
    title: 'Introduction to Nigerian History',
    author: 'Professor Chinua Achebe',
    isbn: '9780547928227',
    category: 'Dewey Decimal Classification (DDC)',
    format: 'Print Books',
    section: 'Special Collections (Africana)',
    classificationCode: '966.9 AC4',
    quantity: 12,
    available: 11,
    description: 'Exploring the rich heritage and history of the Nigerian people.',
    coverImage: 'https://picsum.photos/seed/history/400/600'
  },
  {
    id: 'b5',
    title: 'Advanced Computer Engineering Thesis',
    author: 'University Archive',
    isbn: '9780132350884',
    category: 'Library of Congress (LCC)',
    format: 'Non-Print Materials',
    section: 'Theses and Dissertations',
    classificationCode: 'QA76.5 .T45 2024',
    quantity: 4,
    available: 4,
    description: 'CD-ROM archive of university research output.',
    coverImage: 'https://picsum.photos/seed/thesis/400/600'
  }
];

export const INITIAL_BORROWINGS: Borrowing[] = [
  { id: 'bor1', userId: '3', bookId: 'b1', borrowDate: '2023-10-01', returnDate: null, status: 'borrowed' },
  { id: 'bor2', userId: '3', bookId: 'b4', borrowDate: '2023-10-05', returnDate: '2023-10-12', status: 'returned' },
];