import { Directive, ElementRef, Inject, Input, LOCALE_ID, OnChanges, SimpleChanges } from '@angular/core';
import { DecimalPipe } from '@angular/common';

// Anima el número mostrado desde su valor anterior hasta el nuevo, en vez de
// que el KPI cambie de golpe cuando llegan datos nuevos del backend.
@Directive({
  selector: '[appCountUp]',
  standalone: false
})
export class CountUpDirective implements OnChanges {
  @Input('appCountUp') value = 0;
  @Input() countUpFormat = '1.0-0';

  private decimalPipe: DecimalPipe;
  private frameId: number | null = null;

  constructor(private el: ElementRef<HTMLElement>, @Inject(LOCALE_ID) locale: string) {
    this.decimalPipe = new DecimalPipe(locale);
  }

  ngOnChanges(changes: SimpleChanges): void {
    if (!changes['value']) return;
    const from = Number(changes['value'].previousValue) || 0;
    const to = Number(this.value) || 0;
    this.animateTo(from, to);
  }

  private animateTo(from: number, to: number): void {
    if (this.frameId !== null) cancelAnimationFrame(this.frameId);

    const duration = 700;
    const start = performance.now();

    const step = (now: number) => {
      const progress = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      const current = from + (to - from) * eased;
      this.el.nativeElement.textContent = this.decimalPipe.transform(current, this.countUpFormat) ?? '0';

      if (progress < 1) {
        this.frameId = requestAnimationFrame(step);
      } else {
        this.frameId = null;
      }
    };

    this.frameId = requestAnimationFrame(step);
  }
}
