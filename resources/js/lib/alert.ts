import Swal from 'sweetalert2';
import 'sweetalert2/dist/sweetalert2.min.css';

export function alertSuccess(text: string): void {
    void Swal.fire({
        title: '成功！',
        text,
        icon: 'success',
        confirmButtonText: '確定',
    });
}

export function alertError(text: string): void {
    void Swal.fire({
        title: '失敗！',
        text,
        icon: 'error',
        confirmButtonText: '確定',
    });
}

export async function confirmDanger(
    title: string,
    text: string,
    confirmButtonText = '確定刪除',
): Promise<boolean> {
    const result = await Swal.fire({
        title,
        text,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText,
        cancelButtonText: '取消',
    });

    return result.isConfirmed;
}
