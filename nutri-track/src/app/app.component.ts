import { Component } from '@angular/core';
import { RouterOutlet } from '@angular/router';
import { routeAnimations } from './animations';

@Component({
  selector: 'app-root',
  templateUrl: './app.component.html',
  standalone: false,
  styleUrl: './app.component.scss',
  animations: [routeAnimations]
})
export class AppComponent {
  title = 'nutri-track';

  prepareRoute(outlet: RouterOutlet): string {
    if (!outlet || !outlet.isActivated) return '';
    return outlet.activatedRouteData['animation'] ?? outlet.activatedRoute.snapshot.url.join('/') ?? '';
  }
}
