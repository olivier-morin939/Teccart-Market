<td>{{ $row->listing?->article?->title ?? 'Article indisponible' }}</td>
<td>{{ $row->buyer?->fname . ' ' . $row->buyer?->lname }}</td>
<td>{{ number_format($row->sold_price, 2, ',', ' ') . ' $' }}</td>
<td>{{ $row->sold_at?->format('d/m/Y H:i') }}</td>
