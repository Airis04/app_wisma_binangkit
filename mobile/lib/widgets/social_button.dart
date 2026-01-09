import 'package:flutter/material.dart';
import 'package:font_awesome_flutter/font_awesome_flutter.dart';

enum SocialType { facebook, google, apple }

class SocialButton extends StatelessWidget {
  final SocialType type;
  final VoidCallback? onPressed;

  const SocialButton({
    super.key,
    required this.type,
    this.onPressed,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      width: 60,
      height: 60,
      decoration: BoxDecoration(
        border: Border.all(color: Colors.grey.shade300),
        borderRadius: BorderRadius.circular(16),
      ),
      child: Material(
        color: Colors.transparent,
        child: InkWell(
          onTap: onPressed,
          borderRadius: BorderRadius.circular(16),
          child: Center(
            child: _getIcon(),
          ),
        ),
      ),
    );
  }

  Widget _getIcon() {
    switch (type) {
      case SocialType.facebook:
        return const FaIcon(
          FontAwesomeIcons.facebook,
          color: Color(0xFF1877F2),
          size: 28,
        );
      case SocialType.google:
        return const FaIcon(
          FontAwesomeIcons.google,
          color: Color(0xFFDB4437),
          size: 26,
        );
      case SocialType.apple:
        return const FaIcon(
          FontAwesomeIcons.apple,
          color: Colors.black,
          size: 28,
        );
    }
  }
}

class SocialButtonRow extends StatelessWidget {
  final VoidCallback? onFacebookPressed;
  final VoidCallback? onGooglePressed;
  final VoidCallback? onApplePressed;

  const SocialButtonRow({
    super.key,
    this.onFacebookPressed,
    this.onGooglePressed,
    this.onApplePressed,
  });

  @override
  Widget build(BuildContext context) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.center,
      children: [
        SocialButton(
          type: SocialType.facebook,
          onPressed: onFacebookPressed,
        ),
        const SizedBox(width: 20),
        SocialButton(
          type: SocialType.google,
          onPressed: onGooglePressed,
        ),
        const SizedBox(width: 20),
        SocialButton(
          type: SocialType.apple,
          onPressed: onApplePressed,
        ),
      ],
    );
  }
}
