import { trigger, transition, query, style, animate, stagger } from '@angular/animations';

// Transición entre páginas: la que sale se desvanece y la que entra
// aparece con un ligero desplazamiento hacia arriba.
export const routeAnimations = trigger('routeAnimations', [
  transition('* <=> *', [
    query(':enter, :leave', [
      style({ position: 'absolute', width: '100%' })
    ], { optional: true }),
    query(':enter', [
      style({ opacity: 0, transform: 'translateY(16px)' })
    ], { optional: true }),
    query(':leave', [
      animate('150ms ease-in', style({ opacity: 0 }))
    ], { optional: true }),
    query(':enter', [
      animate('320ms 90ms cubic-bezier(.22, 1, .36, 1)', style({ opacity: 1, transform: 'translateY(0)' }))
    ], { optional: true }),
  ])
]);

// Entrada escalonada para listas (resultados de búsqueda, filas de tabla, tarjetas...)
export const listStagger = trigger('listStagger', [
  transition('* => *', [
    query(':enter', [
      style({ opacity: 0, transform: 'translateY(14px)' }),
      stagger(60, [
        animate('320ms cubic-bezier(.22, 1, .36, 1)', style({ opacity: 1, transform: 'translateY(0)' }))
      ])
    ], { optional: true })
  ])
]);
