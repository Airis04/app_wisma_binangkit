import 'package:flutter/material.dart';
import '../models/homestay.dart';

class HomestayGridItem extends StatelessWidget {
  final Homestay homestay;
  final VoidCallback? onTap;
  final VoidCallback? onBookmarkTap;

  const HomestayGridItem({
    super.key,
    required this.homestay,
    this.onTap,
    this.onBookmarkTap,
  });

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: onTap,
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          // Image
          Expanded(
            child: ClipRRect(
              borderRadius: BorderRadius.circular(16),
              child: Stack(
                fit: StackFit.expand,
                children: [
                  homestay.image != null
                      ? Image.network(
                          homestay.image!,
                          fit: BoxFit.cover,
                          errorBuilder: (_, __, ___) => Container(
                            color: Colors.grey.shade300,
                            child: const Icon(
                              Icons.hotel,
                              size: 40,
                              color: Colors.grey,
                            ),
                          ),
                        )
                      : Container(
                          color: Colors.grey.shade300,
                          child: const Icon(
                            Icons.hotel,
                            size: 40,
                            color: Colors.grey,
                          ),
                        ),
                ],
              ),
            ),
          ),

          const SizedBox(height: 8),

          // Name
          Text(
            homestay.name,
            style: const TextStyle(fontSize: 14, fontWeight: FontWeight.w600),
            maxLines: 2,
            overflow: TextOverflow.ellipsis,
            textAlign: TextAlign.center,
          ),

          const SizedBox(height: 4),

          // Rating and Price row
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Row(
                mainAxisSize: MainAxisSize.min,
                children: [
                  const Icon(Icons.star, color: Colors.amber, size: 14),
                  const SizedBox(width: 2),
                  Text(
                    homestay.rating.toString(),
                    style: const TextStyle(
                      fontSize: 12,
                      fontWeight: FontWeight.w500,
                    ),
                  ),
                ],
              ),
              GestureDetector(
                onTap: onBookmarkTap,
                child: Icon(
                  homestay.isBookmarked
                      ? Icons.bookmark
                      : Icons.bookmark_border,
                  color: homestay.isBookmarked
                      ? Theme.of(context).primaryColor
                      : Colors.grey,
                  size: 20,
                ),
              ),
            ],
          ),

          const SizedBox(height: 2),

          // Price
          Text(
            'Rp ${homestay.pricePerNight.toStringAsFixed(0)}/night',
            style: TextStyle(
              fontSize: 14,
              fontWeight: FontWeight.bold,
              color: Theme.of(context).primaryColor,
            ),
          ),
        ],
      ),
    );
  }
}
