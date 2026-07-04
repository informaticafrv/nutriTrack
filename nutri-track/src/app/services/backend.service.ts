import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';
import { environment } from '../../environments/environment';

@Injectable({
  providedIn: 'root'
})
export class BackendService {
  private apiUrl = `${environment.apiUrl}`;

  constructor(private http: HttpClient) { }

  // Enviar un alimento al diario de Laravel
  guardarEnDiario(datos: any): Observable<any> {
    return this.http.post(`${this.apiUrl}/diario`, datos);
  }

  // Obtener los registros de una fecha concreta
  obtenerDiario(fecha: string): Observable<any[]> {
    return this.http.get<any[]>(`${this.apiUrl}/diario/${fecha}`);
  }
}
