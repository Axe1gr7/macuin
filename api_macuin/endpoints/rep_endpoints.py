from fastapi import APIRouter
from fastapi.responses import StreamingResponse
from api_macuin.schemas.rep_schemas import ReporteConfig
import pandas as pd
from openpyxl import Workbook
import io
from docx import Document
from fpdf import FPDF

router = APIRouter(
    prefix="/v1/rep",
    tags=["REPORTES Y EXPORTACIONES"]
)

@router.post("/exportar/excel")
async def exportar_excel(config: ReporteConfig):
    df = pd.DataFrame(config.filas, columns=config.columnas)
    
    stream = io.BytesIO()
    with pd.ExcelWriter(stream, engine='openpyxl') as writer:
        df.to_excel(writer, index=False, sheet_name='Reporte')
    stream.seek(0)
    
    return StreamingResponse(
        stream,
        media_type="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
        headers={"Content-Disposition": f"attachment; filename=reporte.xlsx"}
    )

@router.post("/exportar/word")
async def exportar_word(config: ReporteConfig):
    doc = Document()
    doc.add_heading(config.titulo, 0)
    
    table = doc.add_table(rows=1, cols=len(config.columnas))
    table.style = 'Table Grid'
    
    hdr_cells = table.rows[0].cells
    for i, col in enumerate(config.columnas):
        hdr_cells[i].text = col
        
    for fila in config.filas:
        row_cells = table.add_row().cells
        for i, item in enumerate(fila):
            if i < len(row_cells):
                row_cells[i].text = str(item)
                
    stream = io.BytesIO()
    doc.save(stream)
    stream.seek(0)
    
    return StreamingResponse(
        stream,
        media_type="application/vnd.openxmlformats-officedocument.wordprocessingml.document",
        headers={"Content-Disposition": f"attachment; filename=reporte.docx"}
    )

@router.post("/exportar/pdf")
async def exportar_pdf(config: ReporteConfig):
    pdf = FPDF(orientation='L', unit='mm', format='A4')
    pdf.add_page()
    
    pdf.set_font("Helvetica", "B", 20)
    pdf.set_text_color(234, 88, 12)
    pdf.cell(0, 10, "MACUIN STORE", border=False, align='L')
    pdf.ln(8)
    
    pdf.set_font("Helvetica", "B", 14)
    pdf.set_text_color(50, 50, 50)
    pdf.cell(0, 10, config.titulo, border=False, align='L')
    pdf.ln(12)
    
    if len(config.columnas) > 0:
        col_width = pdf.epw / len(config.columnas)
        pdf.set_draw_color(220, 220, 220)
        
        pdf.set_fill_color(234, 88, 12)
        pdf.set_text_color(255, 255, 255)
        pdf.set_font("Helvetica", "B", 10)
        for col in config.columnas:
            pdf.cell(col_width, 10, str(col).encode('latin-1', 'replace').decode('latin-1'), border=1, align='C', fill=True)
        pdf.ln()
        
        pdf.set_text_color(50, 50, 50)
        pdf.set_font("Helvetica", "", 9)
        pdf.set_fill_color(248, 248, 248)
        fill = False
        
        for fila in config.filas:
            if pdf.get_y() > 180:
                pdf.add_page()
                pdf.set_fill_color(234, 88, 12)
                pdf.set_text_color(255, 255, 255)
                pdf.set_font("Helvetica", "B", 10)
                for col in config.columnas:
                    pdf.cell(col_width, 10, str(col).encode('latin-1', 'replace').decode('latin-1'), border=1, align='C', fill=True)
                pdf.ln()
                pdf.set_text_color(50, 50, 50)
                pdf.set_font("Helvetica", "", 9)
                pdf.set_fill_color(248, 248, 248)

            for item in fila:
                texto = str(item).encode('latin-1', 'replace').decode('latin-1')
                pdf.cell(col_width, 10, texto, border=1, fill=fill)
            pdf.ln()
            fill = not fill
            
    stream = io.BytesIO(pdf.output())
    stream.seek(0)
    
    return StreamingResponse(
        stream,
        media_type="application/pdf",
        headers={"Content-Disposition": "attachment; filename=reporte.pdf"}
    )
