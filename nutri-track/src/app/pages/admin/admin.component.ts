import { Component, OnInit } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { environment } from '../../../environments/environment';
import { listStagger } from '../../animations';

@Component({
  selector: 'app-admin',
  standalone: false,
  templateUrl: './admin.component.html',
  styleUrl: './admin.component.scss',
  animations: [listStagger]
})
export class AdminComponent implements OnInit {
  usuarios: any[] = [];
  cargando: boolean = true;
  total: number = 0;
  paginaActual: number = 1;
  ultimaPagina: number = 1;
  private apiUrl = `${environment.apiUrl}/admin/usuarios`;

  constructor(private http: HttpClient) {}

  ngOnInit(): void {
    this.cargarUsuarios();
  }

  cargarUsuarios(pagina: number = 1) {
    this.cargando = true;
    this.http.get<any>(`${this.apiUrl}?page=${pagina}`).subscribe({
      next: (respuesta) => {
        this.usuarios = respuesta.data;
        this.total = respuesta.total;
        this.paginaActual = respuesta.current_page;
        this.ultimaPagina = respuesta.last_page;
        this.cargando = false;
      },
      error: () => {
        this.cargando = false;
      }
    });
  }

  paginaAnterior() {
    if (this.paginaActual > 1) this.cargarUsuarios(this.paginaActual - 1);
  }

  paginaSiguiente() {
    if (this.paginaActual < this.ultimaPagina) this.cargarUsuarios(this.paginaActual + 1);
  }

  eliminarUsuario(id: number, nombre: string) {
    if (confirm(`¿Estás seguro de que quieres eliminar a ${nombre}? Esta acción no se puede deshacer.`)) {
      this.http.delete(`${this.apiUrl}/${id}`).subscribe({
        next: () => {
          alert('Usuario eliminado con éxito');
          this.cargarUsuarios();
        },
        error: () => alert('Error al intentar eliminar el usuario.')
      });
    }
  }
}
